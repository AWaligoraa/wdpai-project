<?php

declare(strict_types=1);

namespace App\Service;

final class MapaTurystycznaWaypointNamer
{
    /**
     * @param list<array{name: string, latitude: float, longitude: float, elevation_m: int|null}> $waypoints
     * @return list<array{name: string, latitude: float, longitude: float, elevation_m: int|null}>
     */
    public function enrich(?string $routeUrl, array $waypoints): array
    {
        if ($routeUrl === null || $waypoints === [] || !$this->isMapaTurystycznaRoute($routeUrl)) {
            return $waypoints;
        }

        $names = $this->fetchNames($routeUrl);
        if (count($names) !== count($waypoints)) {
            return $waypoints;
        }

        foreach ($waypoints as $index => $waypoint) {
            $name = trim($names[$index] ?? '');
            if ($name !== '') {
                $waypoints[$index]['name'] = $name;
            }
        }

        return $waypoints;
    }

    /**
     * @param list<array{name: string}> $waypoints
     */
    public function hasGenericNames(array $waypoints): bool
    {
        foreach ($waypoints as $waypoint) {
            $name = trim($waypoint['name']);
            if ($name === 'Start' || $name === 'Meta' || $name === 'Start / meta' || str_starts_with($name, 'Punkt ')) {
                return true;
            }
        }

        return false;
    }

    private function isMapaTurystycznaRoute(string $routeUrl): bool
    {
        $host = parse_url($routeUrl, PHP_URL_HOST);

        return is_string($host) && str_ends_with($host, 'mapa-turystyczna.pl');
    }

    /**
     * @return list<string>
     */
    private function fetchNames(string $routeUrl): array
    {
        $curl = curl_init($routeUrl);
        if ($curl === false) {
            return [];
        }

        curl_setopt_array($curl, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT => 5,
            CURLOPT_USERAGENT => 'GranTrailApp/1.0',
        ]);

        $html = curl_exec($curl);
        $status = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        if (!is_string($html) || $status !== 200) {
            return [];
        }

        preg_match_all(
            '/name="route\[waypoint_\d+\]"[^>]*value="([^"]*)"/',
            $html,
            $matches,
        );

        $names = [];
        foreach ($matches[1] ?? [] as $name) {
            $names[] = html_entity_decode((string) $name, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }

        return $names;
    }
}
