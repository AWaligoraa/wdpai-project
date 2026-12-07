<?php

declare(strict_types=1);

namespace App\Dto;

/**
 * DTO — dane formularza nowego szlaku przekazywane między warstwami.
 */
final class CreateTrailDTO
{
    public function __construct(
        public string $name,
        public string $region,
        public string $description,
        public float $lengthKm,
        public int $elevationM,
        public string $exposure,
        public int $technical,
        public int $fitness,
        public bool $hasHut,
    ) {
    }

    /** @param array<string, mixed> $input */
    public static function fromArray(array $input): self
    {
        return new self(
            trim((string) ($input['name'] ?? '')),
            trim((string) ($input['region'] ?? '')),
            trim((string) ($input['description'] ?? '')),
            (float) ($input['length'] ?? 0),
            (int) ($input['elevation'] ?? 0),
            (string) ($input['exposure'] ?? ''),
            (int) ($input['difficulty'] ?? 0),
            (int) ($input['fitness'] ?? 0),
            isset($input['hut']) && (string) $input['hut'] === '1',
        );
    }
}
