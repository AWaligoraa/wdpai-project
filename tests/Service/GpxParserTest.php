<?php

declare(strict_types=1);

namespace App\Tests\Service;

use App\Service\GpxParser;
use App\Service\Translator;
use PHPUnit\Framework\TestCase;
use RuntimeException;

final class GpxParserTest extends TestCase
{
    private GpxParser $parser;

    protected function setUp(): void
    {
        $this->parser = new GpxParser(new Translator('pl'));
    }

    public function testParsesLoopRoute(): void
    {
        $result = $this->parser->parseFile($this->fixture('loop.gpx'));

        $this->assertTrue($result['isLoop']);
        $this->assertCount(3, $result['points']);
        $this->assertSame(120, $result['elevationGainM']);
        $this->assertSame(1000, $result['minElevationM']);
        $this->assertSame(1120, $result['maxElevationM']);
        $this->assertGreaterThan(0, $result['distanceKm']);
        $this->assertSame('Start / meta', $result['waypoints'][0]['name']);
        $this->assertSame('Start / meta', $result['waypoints'][1]['name']);
    }

    public function testParsesOneWayRouteWithNamedWaypoints(): void
    {
        $result = $this->parser->parseFile($this->fixture('one-way.gpx'));

        $this->assertFalse($result['isLoop']);
        $this->assertSame(300, $result['elevationGainM']);
        $this->assertSame('Start', $result['waypoints'][0]['name']);
        $this->assertSame('Meta', $result['waypoints'][1]['name']);
        $this->assertSame(1000, $result['waypoints'][0]['elevation_m']);
        $this->assertSame(1300, $result['waypoints'][1]['elevation_m']);
    }

    public function testRejectsMissingFile(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Nie znaleziono pliku GPX.');

        $this->parser->parseFile($this->fixture('missing.gpx'));
    }

    public function testRejectsInvalidXml(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Plik GPX jest nieprawidłowy.');

        $this->parser->parseFile($this->fixture('invalid.gpx'));
    }

    public function testRejectsTrackWithOnePoint(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Plik GPX musi zawierać co najmniej dwa punkty trasy.');

        $this->parser->parseFile($this->fixture('one-point.gpx'));
    }

    public function testRejectsInvalidCoordinates(): void
    {
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Plik GPX zawiera nieprawidłowe współrzędne.');

        $this->parser->parseFile($this->fixture('bad-coords.gpx'));
    }

    private function fixture(string $name): string
    {
        return dirname(__DIR__) . '/fixtures/gpx/' . $name;
    }
}
