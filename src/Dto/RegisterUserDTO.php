<?php

declare(strict_types=1);

namespace App\Dto;

/**
 * DTO — prosty pojemnik na dane z formularza rejestracji, bez logiki biznesowej.
 */
final class RegisterUserDTO
{
    public function __construct(
        public string $name,
        public string $email,
        public string $password,
    ) {
    }

    /** @param array<string, mixed> $input */
    public static function fromArray(array $input): self
    {
        return new self(
            trim((string) ($input['name'] ?? '')),
            trim((string) ($input['email'] ?? '')),
            (string) ($input['password'] ?? ''),
        );
    }
}
