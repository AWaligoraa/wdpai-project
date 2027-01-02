<?php

declare(strict_types=1);

namespace App\Tests\Service;

use App\Service\MapaTurystycznaWaypointNamer;
use PHPUnit\Framework\TestCase;

final class MapaTurystycznaWaypointNamerTest extends TestCase
{
    private MapaTurystycznaWaypointNamer $namer;

    protected function setUp(): void
    {
        $this->namer = new MapaTurystycznaWaypointNamer();
    }

    public function testDetectsGenericWaypointNames(): void
    {
        $this->assertTrue($this->namer->hasGenericNames([
            ['name' => 'Start / meta'],
            ['name' => 'Punkt 2'],
        ]));
        $this->assertFalse($this->namer->hasGenericNames([
            ['name' => 'Kuźnice'],
            ['name' => 'Nosal'],
        ]));
    }

    public function testLeavesWaypointsUnchangedWithoutMapaTurystycznaUrl(): void
    {
        $waypoints = [
            ['name' => 'Start', 'latitude' => 49.27, 'longitude' => 19.98, 'elevation_m' => 1000],
        ];

        $this->assertSame($waypoints, $this->namer->enrich(null, $waypoints));
        $this->assertSame($waypoints, $this->namer->enrich('https://example.com/route', $waypoints));
        $this->assertSame([], $this->namer->enrich('https://mapa-turystyczna.pl/route?q=1', []));
    }
}
