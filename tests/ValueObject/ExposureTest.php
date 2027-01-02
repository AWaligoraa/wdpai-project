<?php

declare(strict_types=1);

namespace App\Tests\ValueObject;

use App\ValueObject\Exposure;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ExposureTest extends TestCase
{
    #[DataProvider('allowedValues')]
    public function testAcceptsAllowedValue(string $input, string $value, string $label): void
    {
        $exposure = new Exposure($input);

        $this->assertSame($value, $exposure->value());
        $this->assertSame($label, $exposure->label());
    }

    public function testRejectsUnknownValue(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Niedozwolony poziom ekspozycji.');

        new Exposure('ekstremalna');
    }

    /** @return list<array{0: string, 1: string, 2: string}> */
    public static function allowedValues(): array
    {
        return [
            ['niska', 'niska', 'niska'],
            [' SREDNIA ', 'srednia', 'średnia'],
            ['wysoka', 'wysoka', 'wysoka'],
            ['skrajna', 'skrajna', 'skrajna'],
        ];
    }
}
