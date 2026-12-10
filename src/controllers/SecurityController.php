<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\UserRepository;
use PDOException;
use Throwable;

final class SecurityController extends AppController
{
    public function __construct(private UserRepository $users)
    {
    }

    public function login(): void
    {
        if (!$this->isPost()) {
            $this->render('login', [
                'pageTitle' => 'Logowanie',
                'registered' => isset($_GET['registered']),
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
        $_SESSION['logged_in_at'] = time();

        $this->redirect('/trails');
    }

    public function register(): void
    {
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

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $errors[] = 'Podaj poprawny adres e-mail.';
        }

        if (mb_strlen($password) < 8) {
            $errors[] = 'Hasło musi mieć co najmniej 8 znaków.';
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

        $passwordHash = password_hash($password, PASSWORD_DEFAULT);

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

        $this->redirect('/login?registered=1');
    }

    public function logout(): void
    {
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
        $this->redirect('/login');
    }
}
