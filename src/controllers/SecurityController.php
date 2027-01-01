<?php

declare(strict_types=1);

namespace App\Controller;

use App\Repository\UserRepository;
use App\Service\MailService;
use App\Service\Translator;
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
        Translator $translator,
        private UserRepository $users,
        private MailService $mailer,
    ) {
        parent::__construct($translator);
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
                'pageTitle' => $this->t('auth.login_title'),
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
                'pageTitle' => $this->t('auth.login_title'),
                'errors' => [$this->t('error.csrf')],
            ]);
            return;
        }

        if (
            mb_strlen($email) > self::EMAIL_MAX_LENGTH
            || mb_strlen($password) > self::PASSWORD_MAX_LENGTH
        ) {
            $this->render('login', [
                'pageTitle' => $this->t('auth.login_title'),
                'errors' => [$this->t('error.input_length')],
            ]);
            return;
        }

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $this->render('login', [
                'pageTitle' => $this->t('auth.login_title'),
                'errors' => [$this->t('error.login')],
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
                'pageTitle' => $this->t('auth.login_title'),
                'errors' => [$this->t('error.login')],
                'email' => $email,
            ]);
            return;
        }

        $locale = $_SESSION['lang'] ?? $this->translator->locale();
        session_regenerate_id(true);
        $_SESSION['lang'] = $locale;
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
                'pageTitle' => $this->t('auth.register_title'),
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
            $errors[] = $this->t('error.csrf');
        }

        if ($name === '') {
            $errors[] = $this->t('error.name');
        }

        if (mb_strlen($name) > self::NAME_MAX_LENGTH) {
            $errors[] = $this->t('error.name_length', ['max' => self::NAME_MAX_LENGTH]);
        }

        if (mb_strlen($email) > self::EMAIL_MAX_LENGTH) {
            $errors[] = $this->t('error.email_length', ['max' => self::EMAIL_MAX_LENGTH]);
        }

        if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $errors[] = $this->t('error.email');
        }

        if (mb_strlen($password) < self::PASSWORD_MIN_LENGTH) {
            $errors[] = $this->t('error.password_min', ['min' => self::PASSWORD_MIN_LENGTH]);
        }

        if (mb_strlen($password) > self::PASSWORD_MAX_LENGTH) {
            $errors[] = $this->t('error.password_max', ['max' => self::PASSWORD_MAX_LENGTH]);
        }

        if ($password !== $confirmation) {
            $errors[] = $this->t('error.password_mismatch');
        }

        if ($errors === [] && $this->users->findByEmail($email) !== null) {
            $errors[] = $this->t('error.email_taken');
        }

        if ($errors !== []) {
            $this->render('register', [
                'pageTitle' => $this->t('auth.register_title'),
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
                'pageTitle' => $this->t('auth.register_title'),
                'errors' => [$this->t('error.email_taken')],
                'form' => [
                    'name' => $name,
                    'email' => $email,
                ],
            ]);
            return;
        } catch (Throwable) {
            $this->render('register', [
                'pageTitle' => $this->t('auth.register_title'),
                'errors' => [$this->t('error.register')],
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
            exit($this->t('error.csrf_invalid'));
        }

        $locale = $_SESSION['lang'] ?? $this->translator->locale();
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
        session_start();
        $_SESSION['lang'] = $locale;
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
            'pageTitle' => $this->t('error.https_title'),
            'eyebrow' => $this->t('error.https_eyebrow'),
            'heading' => 'HTTPS',
            'message' => $this->t('error.https'),
        ]);
        exit;
    }
}
