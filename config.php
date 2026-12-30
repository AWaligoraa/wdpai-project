<?php

declare(strict_types=1);

function gran_env(string $key, ?string $fallbackKey = null): string
{
    $candidates = [$key];
    if ($fallbackKey !== null) {
        $candidates[] = $fallbackKey;
    }

    foreach ($candidates as $candidate) {
        $value = $_ENV[$candidate] ?? $_SERVER[$candidate] ?? getenv($candidate);
        if (is_string($value) && $value !== '') {
            return $value;
        }
    }

    throw new RuntimeException('Brak wymaganej zmiennej środowiskowej: ' . $key);
}

define('DB_USERNAME', gran_env('DB_USER', 'POSTGRES_USER'));
define('DB_PASSWORD', gran_env('DB_PASSWORD', 'POSTGRES_PASSWORD'));
define('DB_HOST', gran_env('DB_HOST'));
define('DB_PORT', (int) gran_env('DB_PORT', 'POSTGRES_PORT'));
define('DB_NAME', gran_env('DB_NAME', 'POSTGRES_DB'));

define('MAIL_HOST', gran_env('MAIL_HOST'));
define('MAIL_PORT', (int) gran_env('MAIL_PORT'));
define('MAIL_FROM', gran_env('MAIL_FROM'));
define('MAIL_FROM_NAME', gran_env('MAIL_FROM_NAME'));
