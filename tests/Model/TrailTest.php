<?php

declare(strict_types=1);

namespace App\Tests\Model;

use App\Model\Trail;
use PHPUnit\Framework\TestCase;

final class TrailTest extends TestCase
{
    public function testReturnsEnglishDescriptionWhenLocaleIsEnglish(): void
    {
        $trail = $this->trail('Opis po polsku', 'English description');

        $this->assertSame('English description', $trail->descriptionForLocale('en'));
        $this->assertSame('Opis po polsku', $trail->descriptionForLocale('pl'));
    }

    public function testFallsBackToPolishWhenEnglishDescriptionIsEmpty(): void
    {
        $trail = $this->trail('Opis po polsku', '   ');

        $this->assertSame('Opis po polsku', $trail->descriptionForLocale('en'));
    }

    public function testReturnsNullWhenBothDescriptionsAreEmpty(): void
    {
        $trail = $this->trail('  ', null);

        $this->assertNull($trail->descriptionForLocale('en'));
        $this->assertNull($trail->descriptionForLocale('pl'));
    }

    public function testShortDescriptionUsesLocaleAndEllipsis(): void
    {
        $trail = $this->trail('Polski opis szlaku jest dłuższy', 'English trail description is longer');

        $this->assertSame('English trail description is longer', $trail->getShortDescription(80, 'en'));
        $this->assertSame('Polski opis...', $trail->getShortDescription(11, 'pl'));
        $this->assertSame('', $this->trail('', null)->getShortDescription());
    }

    public function testExposureLabelUsesValueObject(): void
    {
        $trail = $this->trail('Opis', null);

        $this->assertSame('skrajna', $trail->getExposureLabel());
        $this->assertTrue($trail->hasHut());
    }

    private function trail(?string $description, ?string $descriptionEn): Trail
    {
        return new Trail(
            1,
            'Orla Perć',
            'Tatry Wysokie',
            $description,
            23.5,
            2059,
            15.0,
            'skrajna',
            5,
            5,
            true,
            descriptionEn: $descriptionEn,
        );
    }
}
