<?php

declare(strict_types=1);

namespace App\ValueObject;

use InvalidArgumentException;

/**
 * Value Object — tożsamość wynika z wartości, obiekt jest niemutowalny
 * i waliduje dane już w konstruktorze.
 */
final class Email
{
    private string $value;

    public function __construct(string $value)
    {
        $normalized = strtolower(trim($value));

        if ($normalized === '' || filter_var($normalized, FILTER_VALIDATE_EMAIL) === false) {
            throw new InvalidArgumentException('Nieprawidłowy adres e-mail.');
        }

        $this->value = $normalized;
    }

    public function value(): string
    {
        return $this->value;
    }

    public function equals(self $other): bool
    {
        return $this->value === $other->value;
    }
}
