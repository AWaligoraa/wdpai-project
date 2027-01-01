<?php

declare(strict_types=1);

namespace App\Controller;

use App\Service\Translator;

final class LocaleController extends AppController
{
    public function __construct(Translator $translator)
    {
        parent::__construct($translator);
    }

    public function polish(): void
    {
        $this->switchTo('pl');
    }

    public function english(): void
    {
        $this->switchTo('en');
    }

    private function switchTo(string $locale): void
    {
        if (in_array($locale, Translator::LOCALES, true)) {
            $_SESSION['lang'] = $locale;
        }

        $this->redirect($this->safeReturnPath());
    }

    private function safeReturnPath(): string
    {
        $referer = (string) ($_SERVER['HTTP_REFERER'] ?? '');
        $parts = parse_url($referer);

        if (!is_array($parts) || empty($parts['path']) || !str_starts_with((string) $parts['path'], '/')) {
            return '/';
        }

        $path = (string) $parts['path'];
        if (str_starts_with($path, '/lang/')) {
            return '/';
        }

        $query = isset($parts['query']) ? '?' . $parts['query'] : '';

        return $path . $query;
    }
}
