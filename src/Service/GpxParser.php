<?php

declare(strict_types=1);

namespace App\Service;

use RuntimeException;
use SimpleXMLElement;

final class GpxParser
{
    private const LOOP_DISTANCE_KM = 0.15;

    public function __construct(private Translator $translator)
    {
    }

    /**
     * @return array{
     *     points: list<array{lat: float, lon: float, ele: float|null, distanceKm: float}>,
     *     waypoints: list<array{name: string, latitude: float, longitude: float, elevation_m: int|null}>,
     *     isLoop: bool,
     *     distanceKm: float,
     *     elevationGainM: int,
     *     minElevationM: int|null,
     *     maxElevationM: int|null,
     *     routeUrl: string|null
     * }
     */
    public function parseFile(string $absolutePath): array
    {
        if (!is_file($absolutePath)) {
            throw new RuntimeException($this->translator->get('gpx.missing'));
        }

        $previous = libxml_use_internal_errors(true);
        $xml = simplexml_load_file($absolutePath);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        if (!$xml instanceof SimpleXMLElement) {
            throw new RuntimeException($this->translator->get('gpx.invalid'));
        }

        $points = $this->readTrackPoints($xml);
        if (count($points) < 2) {
            throw new RuntimeException($this->translator->get('gpx.points'));
        }

        $points = $this->withDistance($points);
        $isLoop = $this->distanceKm(
            $points[0]['lat'],
            $points[0]['lon'],
            $points[array_key_last($points)]['lat'],
            $points[array_key_last($points)]['lon'],
        ) <= self::LOOP_DISTANCE_KM;

        $routeUrl = $this->readRouteUrl($xml);
        $waypoints = $this->readWaypoints($xml);
        if ($waypoints === []) {
            $waypoints = $this->viaPointsFromRouteUrl($routeUrl, $points, $xml, $isLoop);
        }
        if ($waypoints === []) {
            $waypoints = $this->fallbackWaypoints($points, $isLoop);
        } elseif ($isLoop) {
            $waypoints = $this->ensureLoopFinish($waypoints);
        }

        $elevations = array_values(array_filter(
            array_map(static fn (array $point): ?float => $point['ele'], $points),
            static fn (?float $elevation): bool => $elevation !== null,
        ));

        return [
            'points' => $points,
            'waypoints' => $waypoints,
            'isLoop' => $isLoop,
            'distanceKm' => $points[array_key_last($points)]['distanceKm'],
            'elevationGainM' => $this->elevationGain($points),
            'minElevationM' => $elevations === [] ? null : (int) round(min($elevations)),
            'maxElevationM' => $elevations === [] ? null : (int) round(max($elevations)),
            'routeUrl' => $routeUrl,
        ];
    }

    /**
     * @return list<array{lat: float, lon: float, ele: float|null}>
     */
    private function readTrackPoints(SimpleXMLElement $xml): array
    {
        $points = [];

        foreach ($this->nodes($xml, 'trkpt') as $node) {
            $points[] = $this->pointFromNode($node);
        }

        if ($points !== []) {
            return $points;
        }

        foreach ($this->nodes($xml, 'rtept') as $node) {
            $points[] = $this->pointFromNode($node);
        }

        return $points;
    }

    /**
     * @return list<array{name: string, latitude: float, longitude: float, elevation_m: int|null}>
     */
    private function readWaypoints(SimpleXMLElement $xml): array
    {
        $waypoints = [];

        foreach ($this->nodes($xml, 'wpt') as $node) {
            $point = $this->pointFromNode($node);
            $name = trim((string) ($node->name ?? ''));
            $waypoints[] = [
                'name' => $name !== '' ? $name : 'Punkt ' . (count($waypoints) + 1),
                'latitude' => $point['lat'],
                'longitude' => $point['lon'],
                'elevation_m' => $point['ele'] === null ? null : (int) round($point['ele']),
            ];
        }

        if ($waypoints !== []) {
            return $waypoints;
        }

        foreach ($this->nodes($xml, 'rtept') as $node) {
            $name = trim((string) ($node->name ?? ''));
            if ($name === '') {
                continue;
            }

            $point = $this->pointFromNode($node);
            $waypoints[] = [
                'name' => $name,
                'latitude' => $point['lat'],
                'longitude' => $point['lon'],
                'elevation_m' => $point['ele'] === null ? null : (int) round($point['ele']),
            ];
        }

        return $waypoints;
    }

    private function readRouteUrl(SimpleXMLElement $xml): ?string
    {
        foreach ($this->nodes($xml, 'link') as $link) {
            $href = trim((string) ($link['href'] ?? ''));
            if ($href !== '' && str_contains($href, 'q=')) {
                return $href;
            }
        }

        return null;
    }

    /**
     * mapa-turystyczna.pl zapisuje punkty pośrednie w adresie trasy, a nie jako wpt.
     *
     * @param list<array{lat: float, lon: float, ele: float|null, distanceKm: float}> $points
     * @return list<array{name: string, latitude: float, longitude: float, elevation_m: int|null}>
     */
    private function viaPointsFromRouteUrl(?string $routeUrl, array $points, SimpleXMLElement $xml, bool $isLoop): array
    {
        if ($routeUrl === null) {
            return [];
        }

        $query = parse_url($routeUrl, PHP_URL_QUERY);
        if (!is_string($query) || $query === '') {
            return [];
        }

        parse_str($query, $params);
        $rawPoints = trim((string) ($params['q'] ?? ''));
        if ($rawPoints === '') {
            return [];
        }

        [$startName, $endName] = $this->namesFromTrackTitle($xml, $isLoop);
        $waypoints = [];

        foreach (explode(';', $rawPoints) as $pair) {
            $parts = array_map('trim', explode(',', $pair));
            if (count($parts) < 2 || !is_numeric($parts[0]) || !is_numeric($parts[1])) {
                continue;
            }

            $latitude = (float) $parts[0];
            $longitude = (float) $parts[1];
            $nearest = $this->nearestTrackPoint($points, $latitude, $longitude);
            $waypoints[] = [
                'name' => 'Punkt ' . (count($waypoints) + 1),
                'latitude' => $nearest['lat'],
                'longitude' => $nearest['lon'],
                'elevation_m' => $nearest['ele'] === null ? null : (int) round($nearest['ele']),
            ];
        }

        if ($waypoints === []) {
            return [];
        }

        $waypoints[0]['name'] = $startName;
        $lastIndex = array_key_last($waypoints);
        $waypoints[$lastIndex]['name'] = $endName;

        return $waypoints;
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function namesFromTrackTitle(SimpleXMLElement $xml, bool $isLoop): array
    {
        $title = '';
        foreach ($this->nodes($xml, 'name') as $node) {
            $title = trim((string) $node);
            if ($title !== '') {
                break;
            }
        }

        $parts = preg_split('/\s+[–-]\s+/u', $title) ?: [];
        $startName = trim((string) ($parts[0] ?? ''));
        $endName = trim((string) ($parts[1] ?? ''));

        if ($startName === '') {
            $startName = $isLoop ? 'Start / meta' : 'Start';
        }

        if ($endName === '') {
            $endName = $isLoop ? $startName : 'Meta';
        }

        return [$startName, $endName];
    }

    /**
     * @param list<array{lat: float, lon: float, ele: float|null, distanceKm: float}> $points
     * @return array{lat: float, lon: float, ele: float|null, distanceKm: float}
     */
    private function nearestTrackPoint(array $points, float $latitude, float $longitude): array
    {
        $best = $points[0];
        $bestDistance = INF;

        foreach ($points as $point) {
            $distance = $this->distanceKm($latitude, $longitude, $point['lat'], $point['lon']);
            if ($distance < $bestDistance) {
                $bestDistance = $distance;
                $best = $point;
            }
        }

        return $best;
    }

    /**
     * @param list<array{lat: float, lon: float, ele: float|null, distanceKm: float}> $points
     * @return list<array{name: string, latitude: float, longitude: float, elevation_m: int|null}>
     */
    private function fallbackWaypoints(array $points, bool $isLoop): array
    {
        $start = $points[0];
        $end = $points[array_key_last($points)];
        $waypoints = [[
            'name' => 'Start',
            'latitude' => $start['lat'],
            'longitude' => $start['lon'],
            'elevation_m' => $start['ele'] === null ? null : (int) round($start['ele']),
        ]];

        $waypoints[] = [
            'name' => $isLoop ? 'Start / meta' : 'Meta',
            'latitude' => $isLoop ? $start['lat'] : $end['lat'],
            'longitude' => $isLoop ? $start['lon'] : $end['lon'],
            'elevation_m' => $isLoop
                ? ($start['ele'] === null ? null : (int) round($start['ele']))
                : ($end['ele'] === null ? null : (int) round($end['ele'])),
        ];

        if ($isLoop) {
            $waypoints[0]['name'] = 'Start / meta';
        }

        return $waypoints;
    }

    /**
     * @param list<array{name: string, latitude: float, longitude: float, elevation_m: int|null}> $waypoints
     * @return list<array{name: string, latitude: float, longitude: float, elevation_m: int|null}>
     */
    private function ensureLoopFinish(array $waypoints): array
    {
        $first = $waypoints[0];
        $last = $waypoints[array_key_last($waypoints)];

        if ($this->distanceKm(
            $first['latitude'],
            $first['longitude'],
            $last['latitude'],
            $last['longitude'],
        ) <= self::LOOP_DISTANCE_KM) {
            return $waypoints;
        }

        $waypoints[] = [
            'name' => $first['name'],
            'latitude' => $first['latitude'],
            'longitude' => $first['longitude'],
            'elevation_m' => $first['elevation_m'],
        ];

        return $waypoints;
    }

    /**
     * @return list<SimpleXMLElement>
     */
    private function nodes(SimpleXMLElement $xml, string $name): array
    {
        $namespaces = $xml->getDocNamespaces(true);
        $found = [];

        foreach ($namespaces as $namespace) {
            $xml->registerXPathNamespace('gpx', $namespace);
            $matches = $xml->xpath('//gpx:' . $name) ?: [];
            foreach ($matches as $match) {
                $found[] = $match;
            }
        }

        if ($found !== []) {
            return $found;
        }

        return $xml->xpath('//' . $name) ?: [];
    }

    /**
     * @return array{lat: float, lon: float, ele: float|null}
     */
    private function pointFromNode(SimpleXMLElement $node): array
    {
        $lat = (float) ($node['lat'] ?? 0);
        $lon = (float) ($node['lon'] ?? 0);

        if ($lat < -90 || $lat > 90 || $lon < -180 || $lon > 180) {
            throw new RuntimeException($this->translator->get('gpx.coords'));
        }

        $elevation = isset($node->ele) ? (float) $node->ele : null;

        return [
            'lat' => $lat,
            'lon' => $lon,
            'ele' => $elevation,
        ];
    }

    /**
     * @param list<array{lat: float, lon: float, ele: float|null}> $points
     * @return list<array{lat: float, lon: float, ele: float|null, distanceKm: float}>
     */
    private function withDistance(array $points): array
    {
        $distance = 0.0;
        $result = [];

        foreach ($points as $index => $point) {
            if ($index > 0) {
                $previous = $points[$index - 1];
                $distance += $this->distanceKm(
                    $previous['lat'],
                    $previous['lon'],
                    $point['lat'],
                    $point['lon'],
                );
            }

            $result[] = [
                'lat' => $point['lat'],
                'lon' => $point['lon'],
                'ele' => $point['ele'],
                'distanceKm' => round($distance, 3),
            ];
        }

        return $result;
    }

    /**
     * @param list<array{ele: float|null}> $points
     */
    private function elevationGain(array $points): int
    {
        $gain = 0.0;
        $previous = null;

        foreach ($points as $point) {
            if ($point['ele'] === null) {
                continue;
            }

            if ($previous !== null && $point['ele'] > $previous) {
                $gain += $point['ele'] - $previous;
            }

            $previous = $point['ele'];
        }

        return (int) round($gain);
    }

    private function distanceKm(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $earthRadius = 6371.0;
        $latDelta = deg2rad($lat2 - $lat1);
        $lonDelta = deg2rad($lon2 - $lon1);
        $a = sin($latDelta / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($lonDelta / 2) ** 2;

        return 2 * $earthRadius * asin(min(1, sqrt($a)));
    }
}
