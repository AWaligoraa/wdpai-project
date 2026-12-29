<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\UserRepository;
use App\Service\MailService;
use PDOException;
use RuntimeException;
use Throwable;

final class SecurityController extends AppController
{
    private const NAME_MAX_LENGTH = 120;
    private const EMAIL_MAX_LENGTH = 255;
    private const PASSWORD_MIN_LENGTH = 8;
    private const PASSWORD_MAX_LENGTH = 72;

    public function __construct(
        private UserRepository $users,
        private MailService $mailer,
    ) {
    }

    public function login(): void
    {
        $this->requireHttps();

        if (!$this->isPost()) {
            $mailStatus = (string) ($_GET['mail'] ?? '');
            if (!in_array($mailStatus, ['sent', 'failed'], true)) {
                $mailStatus = '';
            }

            $this->render('login', [
                'pageTitle' => 'Logowanie',
                'registered' => ($_GET['registered'] ?? '') === '1',
                'mailStatus' => $mailStatus,
            ]);
            return;
        }

        $email = mb_strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');
        $token = (string) ($_POST['csrfToken'] ?? '');

        if (!$this->isCsrfTokenValid($token)) {
            http_response_code(403);
            $this->render('login', [
                'pageTitle' => 'Logowanie',
                'errors' => ['Formularz wygasł. Odśwież stronę i spróbuj ponownie.'],
            ]);
            return;
        }

        if (
            mb_strlen($email) > self::EMAIL_MAX_LENGTH
            || mb_strlen($password) > self::PASSWORD_MAX_LENGTH
        ) {
            $this->render('login', [
                'pageTitle' => 'Logowanie',
                'errors' => ['Nieprawidłowa długość danych wejściowych.'],
            ]);
            return;
        }

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $this->render('login', [
                'pageTitle' => 'Logowanie',
                'errors' => ['Nieprawidłowy e-mail lub hasło.'],
                'email' => $email,
            ]);
            return;
        }

        $user = $this->users->findByEmail($email);

        if (
            $user === null
            || !password_verify($password, $user->getPasswordHash())
        ) {
            $this->render('login', [
                'pageTitle' => 'Logowanie',
                'errors' => ['Nieprawidłowy e-mail lub hasło.'],
                'email' => $email,
            ]);
            return;
        }

        session_regenerate_id(true);
        $_SESSION['user_id'] = (int) $user->getId();
        $_SESSION['user_email'] = $user->getEmail();
        $_SESSION['user_name'] = $user->getName();
        $_SESSION['user_role'] = $user->getRole();
        $_SESSION['logged_in_at'] = time();

        $this->redirect('/trails');
    }

    public function register(): void
    {
        $this->requireHttps();

        if (!$this->isPost()) {
            $this->render('register', [
                'pageTitle' => 'Rejestracja',
            ]);
            return;
        }

        $name = trim((string) ($_POST['name'] ?? ''));
        $email = mb_strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');
        $confirmation = (string) ($_POST['passwordConfirmation'] ?? '');
        $token = (string) ($_POST['csrfToken'] ?? '');

        $errors = [];

        if (!$this->isCsrfTokenValid($token)) {
            http_response_code(403);
            $errors[] = 'Formularz wygasł. Odśwież stronę i spróbuj ponownie.';
        }

        if ($name === '') {
            $errors[] = 'Podaj imię i nazwisko.';
        }

        if (mb_strlen($name) > self::NAME_MAX_LENGTH) {
            $errors[] = 'Imię i nazwisko może mieć maksymalnie ' . self::NAME_MAX_LENGTH . ' znaków.';
        }

        if (mb_strlen($email) > self::EMAIL_MAX_LENGTH) {
            $errors[] = 'E-mail może mieć maksymalnie ' . self::EMAIL_MAX_LENGTH . ' znaków.';
        }

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $errors[] = 'Podaj poprawny adres e-mail.';
        }

        if (mb_strlen($password) < self::PASSWORD_MIN_LENGTH) {
            $errors[] = 'Hasło musi mieć co najmniej ' . self::PASSWORD_MIN_LENGTH . ' znaków.';
        }

        if (mb_strlen($password) > self::PASSWORD_MAX_LENGTH) {
            $errors[] = 'Hasło może mieć maksymalnie ' . self::PASSWORD_MAX_LENGTH . ' znaków.';
        }

        if ($password !== $confirmation) {
            $errors[] = 'Hasła nie są takie same.';
        }

        if ($errors === [] && $this->users->findByEmail($email) !== null) {
            $errors[] = 'Konto dla tego adresu już istnieje.';
        }

        if ($errors !== []) {
            $this->render('register', [
                'pageTitle' => 'Rejestracja',
                'errors' => $errors,
                'form' => [
                    'name' => $name,
                    'email' => $email,
                ],
            ]);
            return;
        }

        $passwordHash = password_hash($password, PASSWORD_BCRYPT);

        try {
            $this->users->create($name, $email, $passwordHash);
        } catch (PDOException) {
            $this->render('register', [
                'pageTitle' => 'Rejestracja',
                'errors' => ['Konto dla tego adresu już istnieje.'],
                'form' => [
                    'name' => $name,
                    'email' => $email,
                ],
            ]);
            return;
        } catch (Throwable) {
            $this->render('register', [
                'pageTitle' => 'Rejestracja',
                'errors' => ['Nie udało się utworzyć konta. Spróbuj ponownie.'],
                'form' => [
                    'name' => $name,
                    'email' => $email,
                ],
            ]);
            return;
        }

        try {
            $this->mailer->sendWelcomeEmail($email, $name);
            $mailStatus = 'sent';
        } catch (RuntimeException $exception) {
            error_log($exception->getMessage());
            $mailStatus = 'failed';
        }

        $this->redirect('/login?registered=1&mail=' . $mailStatus);
    }

    public function logout(): void
    {
        $this->requireHttps();

        $token = (string) ($_POST['csrfToken'] ?? '');

        if (!$this->isCsrfTokenValid($token)) {
            http_response_code(403);
            exit('Invalid CSRF token');
        }

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'domain' => $params['domain'],
                'secure' => (bool) $params['secure'],
                'httponly' => (bool) $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax',
            ]);
        }

        session_destroy();
        $this->preventCachedResponse();
        $this->redirect('/login');
    }

    private function requireHttps(): void
    {
        $https = $_SERVER['HTTPS'] ?? '';
        $forwardedProto = $_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '';

        $isHttps = ($https !== '' && $https !== 'off')
            || $forwardedProto === 'https';

        if ($isHttps) {
            return;
        }

        http_response_code(403);
        $this->render('not-found', [
            'pageTitle' => 'Wymagane HTTPS',
            'eyebrow' => 'Bezpieczeństwo',
            'heading' => 'HTTPS',
            'message' => 'Logowanie i rejestracja są dostępne tylko przez HTTPS (np. https://localhost:8443).',
        ]);
        exit;
    }
}
