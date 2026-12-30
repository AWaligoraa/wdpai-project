<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\TrailWaypoint;
use PDO;

final class TrailWaypointRepository
{
    public function __construct(private PDO $database)
    {
    }

    /** @return list<TrailWaypoint> */
    public function findByTrailId(int $trailId): array
    {
        $statement = $this->database->prepare(
            'SELECT id, trail_id, name, latitude, longitude, elevation_m, sort_order
             FROM trail_waypoints
             WHERE trail_id = :trail_id
             ORDER BY sort_order ASC, id ASC'
        );
        $statement->bindValue('trail_id', $trailId, PDO::PARAM_INT);
        $statement->execute();

        $waypoints = [];
        foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $waypoints[] = new TrailWaypoint(
                (int) $row['id'],
                (int) $row['trail_id'],
                (string) $row['name'],
                (float) $row['latitude'],
                (float) $row['longitude'],
                $row['elevation_m'] === null ? null : (int) $row['elevation_m'],
                (int) $row['sort_order'],
            );
        }

        return $waypoints;
    }

    /**
     * @param list<array{name: string, latitude: float, longitude: float, elevation_m: int|null}> $waypoints
     */
    public function replaceForTrail(int $trailId, array $waypoints): void
    {
        $delete = $this->database->prepare(
            'DELETE FROM trail_waypoints WHERE trail_id = :trail_id'
        );
        $delete->execute(['trail_id' => $trailId]);

        $insert = $this->database->prepare(
            'INSERT INTO trail_waypoints (
                trail_id, name, latitude, longitude, elevation_m, sort_order
             ) VALUES (
                :trail_id, :name, :latitude, :longitude, :elevation_m, :sort_order
             )'
        );

        foreach ($waypoints as $index => $waypoint) {
            $insert->execute([
                'trail_id' => $trailId,
                'name' => $waypoint['name'],
                'latitude' => $waypoint['latitude'],
                'longitude' => $waypoint['longitude'],
                'elevation_m' => $waypoint['elevation_m'],
                'sort_order' => $index + 1,
            ]);
        }
    }
}
