<?php

declare(strict_types=1);

namespace App\ValueObject;

use InvalidArgumentException;

/**
 * Value Object — dozwolone poziomy ekspozycji szlaku.
 */
final class Exposure
{
    public const ALLOWED = ['niska', 'srednia', 'wysoka', 'skrajna'];

    private string $value;

    public function __construct(string $value)
    {
        $normalized = strtolower(trim($value));

        if (!in_array($normalized, self::ALLOWED, true)) {
            throw new InvalidArgumentException('Niedozwolony poziom ekspozycji.');
        }

        $this->value = $normalized;
    }

    public function value(): string
    {
        return $this->value;
    }

    public function label(): string
    {
        return match ($this->value) {
            'niska' => 'niska',
            'srednia' => 'średnia',
            'wysoka' => 'wysoka',
            'skrajna' => 'skrajna',
        };
    }
}
