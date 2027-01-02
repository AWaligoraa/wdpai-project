<?php

declare(strict_types=1);

namespace App\Tests\Dto;

use App\Dto\CreateTrailDTO;
use PHPUnit\Framework\TestCase;

final class CreateTrailDTOTest extends TestCase
{
    public function testMapsAndTrimsFormInput(): void
    {
        $dto = CreateTrailDTO::fromArray([
            'name' => '  Nosal  ',
            'region' => ' Tatry ',
            'description' => ' Krótka pętla ',
            'length' => '3.1',
            'elevation' => '244',
            'exposure' => 'niska',
            'difficulty' => '2',
            'fitness' => '2',
            'hut' => '1',
        ]);

        $this->assertSame('Nosal', $dto->name);
        $this->assertSame('Tatry', $dto->region);
        $this->assertSame('Krótka pętla', $dto->description);
        $this->assertSame(3.1, $dto->lengthKm);
        $this->assertSame(244, $dto->elevationM);
        $this->assertSame('niska', $dto->exposure);
        $this->assertSame(2, $dto->technical);
        $this->assertSame(2, $dto->fitness);
        $this->assertTrue($dto->hasHut);
    }

    public function testUsesSafeDefaultsForMissingFields(): void
    {
        $dto = CreateTrailDTO::fromArray([]);

        $this->assertSame('', $dto->name);
        $this->assertSame(0.0, $dto->lengthKm);
        $this->assertSame(0, $dto->elevationM);
        $this->assertFalse($dto->hasHut);
    }
}
