<?php

declare(strict_types=1);

namespace App\Tests\ValueObject;

use App\ValueObject\Email;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class EmailTest extends TestCase
{
    public function testNormalizesValidAddress(): void
    {
        $email = new Email('  User@Gran.Local  ');

        $this->assertSame('user@gran.local', $email->value());
    }

    public function testEqualsIgnoresCaseAndWhitespace(): void
    {
        $left = new Email('Admin@Gran.Local');
        $right = new Email(' admin@gran.local ');

        $this->assertTrue($left->equals($right));
    }

    #[DataProvider('invalidEmails')]
    public function testRejectsInvalidAddress(string $value): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Nieprawidłowy adres e-mail.');

        new Email($value);
    }

    /** @return list<array{0: string}> */
    public static function invalidEmails(): array
    {
        return [
            [''],
            ['   '],
            ['not-an-email'],
            ['user@'],
            ['@gran.local'],
        ];
    }
}
