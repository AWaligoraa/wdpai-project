<?php

declare(strict_types=1);

namespace App\Tests\Model;

use App\Model\Crux;
use PHPUnit\Framework\TestCase;

final class CruxTest extends TestCase
{
    public function testReturnsEnglishDescriptionWhenLocaleIsEnglish(): void
    {
        $crux = new Crux(1, 1, 'Komin', 'Opis po polsku', descriptionEn: 'English description');

        $this->assertSame('English description', $crux->descriptionForLocale('en'));
        $this->assertSame('Opis po polsku', $crux->descriptionForLocale('pl'));
    }

    public function testFallsBackToPolishWhenEnglishDescriptionIsMissing(): void
    {
        $crux = new Crux(1, 1, 'Komin', 'Opis po polsku', descriptionEn: '');

        $this->assertSame('Opis po polsku', $crux->descriptionForLocale('en'));
    }

    public function testReturnsNullWhenDescriptionsAreEmpty(): void
    {
        $crux = new Crux(1, 1, 'Komin', '  ', descriptionEn: null);

        $this->assertNull($crux->descriptionForLocale('pl'));
        $this->assertNull($crux->descriptionForLocale('en'));
    }
}
