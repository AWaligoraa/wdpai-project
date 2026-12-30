<?php

declare(strict_types=1);

namespace App\Controller;

abstract class AppController
{
    protected function render(string $template, array $variables = []): void
    {
        $templatePath = dirname(__DIR__, 2) . '/public/views/' . $template . '.html.php';

        if (!is_file($templatePath)) {
            throw new \RuntimeException('View not found: ' . $template);
        }

        if (!isset($variables['csrfToken'])) {
            $variables['csrfToken'] = $this->csrfToken();
        }

        if (!isset($variables['currentUserId'])) {
            $variables['currentUserId'] = $_SESSION['user_id'] ?? null;
        }

        if (!isset($variables['currentUserName'])) {
            $variables['currentUserName'] = $_SESSION['user_name'] ?? null;
        }

        if (!isset($variables['currentUserRole'])) {
            $variables['currentUserRole'] = $_SESSION['user_role'] ?? null;
        }

        if (!isset($variables['isAdmin'])) {
            $variables['isAdmin'] = ($_SESSION['user_role'] ?? '') === 'ADMIN';
        }

        extract($variables, EXTR_SKIP);

        ob_start();
        require $templatePath;
        $content = ob_get_clean();

        require dirname(__DIR__, 2) . '/public/views/layout.html.php';
    }

    protected function isGet(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET';
    }

    protected function isPost(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    }

    protected function redirect(string $path): never
    {
        header('Location: ' . $path, true, 303);
        exit;
    }

    protected function requireLogin(): void
    {
        $this->preventCachedResponse();

        if (empty($_SESSION['user_id'])) {
            http_response_code(401);
            $this->render('not-found', [
                'pageTitle' => 'Wymagane logowanie',
                'eyebrow' => 'Konto',
                'heading' => '401',
                'message' => 'Ta strona wymaga zalogowania.',
                'actionHref' => '/login',
                'actionLabel' => 'Przejdź do logowania',
            ]);
            exit;
        }
    }

    protected function requireAdmin(): void
    {
        $this->requireLogin();

        if (($_SESSION['user_role'] ?? '') !== 'ADMIN') {
            http_response_code(403);
            $this->render('not-found', [
                'pageTitle' => 'Brak uprawnień',
                'eyebrow' => 'Konto',
                'heading' => '403',
                'message' => 'Ta strona jest dostępna tylko dla administratora.',
            ]);
            exit;
        }
    }

    protected function preventCachedResponse(): void
    {
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
    }

    protected function csrfToken(): string
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    protected function isCsrfTokenValid(string $token): bool
    {
        return isset($_SESSION['csrf_token'])
            && hash_equals($_SESSION['csrf_token'], $token);
    }
}
