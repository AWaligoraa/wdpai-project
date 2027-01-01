<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Trail;
use App\Model\TrailRow;
use DateTimeImmutable;
use InvalidArgumentException;
use PDO;
use RuntimeException;

final class TrailRepository
{
    private const SELECT_COLUMNS = 't.id, t.name, t.region, t.description, t.description_en, t.length_km, t.elevation_m,
        t.duration_hours, t.exposure, t.technical, t.fitness, t.has_hut, t.image_path, t.image_alt,
        t.gpx_path, t.created_at, t.updated_at, COUNT(c.id) AS crux_count';

    private const FROM_WITH_CRUX_COUNT = 'FROM trails t
             LEFT JOIN cruxes c ON c.trail_id = t.id';

    public function __construct(private PDO $database)
    {
    }

    /** @return list<Trail> */
    public function findFeatured(int $limit = 3): array
    {
        $statement = $this->database->prepare(
            'SELECT ' . self::SELECT_COLUMNS . '
             ' . self::FROM_WITH_CRUX_COUNT . '
             GROUP BY t.id
             ORDER BY t.id ASC
             LIMIT :limit'
        );
        $statement->bindValue('limit', $limit, PDO::PARAM_INT);
        $statement->execute();

        $trails = [];
        foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $trails[] = $this->mapRowToTrail($row);
        }

        return $trails;
    }

    /** @return list<Trail> */
    public function findAll(): array
    {
        $statement = $this->database->query(
            'SELECT ' . self::SELECT_COLUMNS . '
             ' . self::FROM_WITH_CRUX_COUNT . '
             GROUP BY t.id
             ORDER BY t.created_at DESC'
        );

        $trails = [];
        foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $trails[] = $this->mapRowToTrail($row);
        }

        return $trails;
    }

    public function find(int $id): ?Trail
    {
        $statement = $this->database->prepare(
            'SELECT ' . self::SELECT_COLUMNS . '
             ' . self::FROM_WITH_CRUX_COUNT . '
             WHERE t.id = :id
             GROUP BY t.id'
        );
        $statement->bindValue('id', $id, PDO::PARAM_INT);
        $statement->execute();

        // 1) surowy wiersz jako tablica asocjacyjna
        $row = $statement->fetch(PDO::FETCH_ASSOC);

        if ($row === false) {
            return null;
        }

        // 2) mapowanie tablicy → obiekt domenowy Trail
        return $this->mapRowToTrail($row);
    }

    /**
     * Wariant edukacyjny: PDO samo tworzy obiekt klasy TrailRow (FETCH_CLASS).
     * Wymaga publicznych właściwości o nazwach kolumn SQL.
     */
    public function findRow(int $id): ?TrailRow
    {
        $statement = $this->database->prepare(
            'SELECT t.id, t.name, t.region, t.description, t.description_en, t.length_km, t.elevation_m,
                    t.duration_hours, t.exposure, t.technical, t.fitness, t.has_hut,
                    t.image_path, t.image_alt, t.created_at, t.updated_at
             FROM trails t
             WHERE t.id = :id'
        );
        $statement->bindValue('id', $id, PDO::PARAM_INT);
        $statement->execute();
        $statement->setFetchMode(PDO::FETCH_CLASS, TrailRow::class);

        $row = $statement->fetch();

        return $row === false ? null : $row;
    }

    /**
     * @param array{
     *     exposure?: string|null,
     *     technical_min?: int|null,
     *     technical_max?: int|null,
     *     fitness_min?: int|null,
     *     fitness_max?: int|null,
     *     km_min?: float|null,
     *     km_max?: float|null,
     *     elevation_min?: int|null,
     *     elevation_max?: int|null,
     *     huts?: bool
     * } $filters
     * @return list<Trail>
     */
    public function filter(array $filters): array
    {
        $where = [];
        $params = [];

        if (!empty($filters['exposure'])) {
            $where[] = 't.exposure = :exposure';
            $params['exposure'] = $filters['exposure'];
        }

        if (isset($filters['technical_min']) && $filters['technical_min'] !== null) {
            $where[] = 't.technical >= :technical_min';
            $params['technical_min'] = $filters['technical_min'];
        }

        if (isset($filters['technical_max']) && $filters['technical_max'] !== null) {
            $where[] = 't.technical <= :technical_max';
            $params['technical_max'] = $filters['technical_max'];
        }

        if (isset($filters['fitness_min']) && $filters['fitness_min'] !== null) {
            $where[] = 't.fitness >= :fitness_min';
            $params['fitness_min'] = $filters['fitness_min'];
        }

        if (isset($filters['fitness_max']) && $filters['fitness_max'] !== null) {
            $where[] = 't.fitness <= :fitness_max';
            $params['fitness_max'] = $filters['fitness_max'];
        }

        if (isset($filters['km_min']) && $filters['km_min'] !== null) {
            $where[] = 't.length_km >= :km_min';
            $params['km_min'] = $filters['km_min'];
        }

        if (isset($filters['km_max']) && $filters['km_max'] !== null) {
            $where[] = 't.length_km <= :km_max';
            $params['km_max'] = $filters['km_max'];
        }

        if (isset($filters['elevation_min']) && $filters['elevation_min'] !== null) {
            $where[] = 't.elevation_m >= :elevation_min';
            $params['elevation_min'] = $filters['elevation_min'];
        }

        if (isset($filters['elevation_max']) && $filters['elevation_max'] !== null) {
            $where[] = 't.elevation_m <= :elevation_max';
            $params['elevation_max'] = $filters['elevation_max'];
        }

        if (!empty($filters['huts'])) {
            $where[] = 't.has_hut = TRUE';
        }

        $sql = 'SELECT ' . self::SELECT_COLUMNS . ' ' . self::FROM_WITH_CRUX_COUNT;

        if ($where !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }

        $sql .= ' GROUP BY t.id ORDER BY t.created_at DESC';

        $statement = $this->database->prepare($sql);
        $statement->execute($params);

        $trails = [];
        foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $trails[] = $this->mapRowToTrail($row);
        }

        return $trails;
    }

    public function save(Trail $trail): void
    {
        $statement = $this->database->prepare(
            'INSERT INTO trails (
                name, region, description, description_en, length_km, elevation_m, duration_hours,
                exposure, technical, fitness, has_hut, image_path, image_alt, gpx_path
             ) VALUES (
                :name, :region, :description, :description_en, :length_km, :elevation_m, :duration_hours,
                :exposure, :technical, :fitness, :has_hut, :image_path, :image_alt, :gpx_path
             )
             RETURNING id'
        );
        $this->bindTrailValues($statement, $trail);
        $statement->execute();

        $trail->setId((int) $statement->fetchColumn());
    }

    public function update(Trail $trail): void
    {
        if ($trail->getId() === null) {
            throw new InvalidArgumentException('Nie można zaktualizować szlaku bez id.');
        }

        $statement = $this->database->prepare(
            'UPDATE trails
             SET name = :name,
                 region = :region,
                 description = :description,
                 description_en = :description_en,
                 length_km = :length_km,
                 elevation_m = :elevation_m,
                 duration_hours = :duration_hours,
                 exposure = :exposure,
                 technical = :technical,
                 fitness = :fitness,
                 has_hut = :has_hut,
                 image_path = :image_path,
                 image_alt = :image_alt,
                 gpx_path = :gpx_path,
                 updated_at = CURRENT_TIMESTAMP
             WHERE id = :id'
        );
        $statement->bindValue('id', $trail->getId(), PDO::PARAM_INT);
        $this->bindTrailValues($statement, $trail);
        $statement->execute();
    }

    public function delete(int $id): void
    {
        $statement = $this->database->prepare(
            'DELETE FROM trails WHERE id = :id'
        );
        $statement->execute(['id' => $id]);
    }

    private function bindTrailValues(\PDOStatement $statement, Trail $trail): void
    {
        $statement->bindValue('name', $trail->getName());
        $statement->bindValue('region', $trail->getRegion());
        $statement->bindValue('description', $trail->getDescription());
        $statement->bindValue('description_en', $trail->getDescriptionEn());
        $statement->bindValue('length_km', $trail->getLengthKm());
        $statement->bindValue('elevation_m', $trail->getElevationM(), PDO::PARAM_INT);
        $statement->bindValue('duration_hours', $trail->getDurationHours());
        $statement->bindValue('exposure', $trail->getExposure());
        $statement->bindValue('technical', $trail->getTechnical(), PDO::PARAM_INT);
        $statement->bindValue('fitness', $trail->getFitness(), PDO::PARAM_INT);
        $statement->bindValue('has_hut', $trail->hasHut(), PDO::PARAM_BOOL);
        $statement->bindValue('image_path', $trail->getImagePath());
        $statement->bindValue('image_alt', $trail->getImageAlt());
        $statement->bindValue('gpx_path', $trail->getGpxPath());
    }

    /**
     * Ręczne mapowanie FETCH_ASSOC → Entity.
     * Chroni typy, nazwy pól i pozwala używać metod obiektu w widoku.
     *
     * @param array<string, mixed> $row
     */
    private function mapRowToTrail(array $row): Trail
    {
        if (!isset($row['id'], $row['name'], $row['exposure'])) {
            throw new RuntimeException('Niepełny wiersz trails do mapowania.');
        }

        return new Trail(
            (int) $row['id'],
            (string) $row['name'],
            $row['region'] === null ? null : (string) $row['region'],
            $row['description'] === null ? null : (string) $row['description'],
            (float) $row['length_km'],
            (int) $row['elevation_m'],
            $row['duration_hours'] === null ? null : (float) $row['duration_hours'],
            (string) $row['exposure'],
            (int) $row['technical'],
            (int) $row['fitness'],
            $this->toBool($row['has_hut']),
            $row['image_path'] === null ? null : (string) $row['image_path'],
            $row['image_alt'] === null ? null : (string) $row['image_alt'],
            ($row['gpx_path'] ?? null) === null || $row['gpx_path'] === '' ? null : (string) $row['gpx_path'],
            new DateTimeImmutable((string) $row['created_at']),
            new DateTimeImmutable((string) $row['updated_at']),
            (int) ($row['crux_count'] ?? 0),
            ($row['description_en'] ?? null) === null || $row['description_en'] === ''
                ? null
                : (string) $row['description_en'],
        );
    }

    private function toBool(mixed $value): bool
    {
        return $value === true
            || $value === 1
            || $value === '1'
            || $value === 't'
            || $value === 'true';
    }
}
