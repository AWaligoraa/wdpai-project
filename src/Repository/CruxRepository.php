<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Crux;
use DateTimeImmutable;
use InvalidArgumentException;
use PDO;

final class CruxRepository
{
    private const SELECT_COLUMNS = 'id, trail_id, name, description, description_en, sort_order,
        image_path, video_path, created_at, updated_at';

    public function __construct(private PDO $database)
    {
    }

    /** @return list<Crux> */
    public function findAll(): array
    {
        $statement = $this->database->query(
            'SELECT ' . self::SELECT_COLUMNS . '
             FROM cruxes
             ORDER BY trail_id ASC, sort_order ASC'
        );

        $cruxes = [];
        foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $cruxes[] = $this->mapRowToCrux($row);
        }

        return $cruxes;
    }

    public function find(int $id): ?Crux
    {
        $statement = $this->database->prepare(
            'SELECT ' . self::SELECT_COLUMNS . '
             FROM cruxes
             WHERE id = :id'
        );
        $statement->bindValue('id', $id, PDO::PARAM_INT);
        $statement->execute();

        $row = $statement->fetch(PDO::FETCH_ASSOC);

        return $row === false ? null : $this->mapRowToCrux($row);
    }

    public function findOnTrail(int $trailId, int $cruxId): ?Crux
    {
        $statement = $this->database->prepare(
            'SELECT c.id, c.trail_id, c.name, c.description, c.description_en, c.sort_order,
                    c.image_path, c.video_path, c.created_at, c.updated_at
             FROM cruxes c
             INNER JOIN trails t ON t.id = c.trail_id
             WHERE c.id = :crux_id AND t.id = :trail_id'
        );
        $statement->execute([
            'crux_id' => $cruxId,
            'trail_id' => $trailId,
        ]);

        $row = $statement->fetch(PDO::FETCH_ASSOC);

        return $row === false ? null : $this->mapRowToCrux($row);
    }

    /** @return list<Crux> */
    public function findByTrailId(int $trailId): array
    {
        $statement = $this->database->prepare(
            'SELECT ' . self::SELECT_COLUMNS . '
             FROM cruxes
             WHERE trail_id = :trail_id
             ORDER BY sort_order ASC'
        );
        $statement->bindValue('trail_id', $trailId, PDO::PARAM_INT);
        $statement->execute();

        $cruxes = [];
        foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $cruxes[] = $this->mapRowToCrux($row);
        }

        return $cruxes;
    }

    public function nextSortOrder(int $trailId): int
    {
        $statement = $this->database->prepare(
            'SELECT COALESCE(MAX(sort_order), 0) + 1
             FROM cruxes
             WHERE trail_id = :trail_id'
        );
        $statement->bindValue('trail_id', $trailId, PDO::PARAM_INT);
        $statement->execute();

        return (int) $statement->fetchColumn();
    }

    public function save(Crux $crux): void
    {
        $statement = $this->database->prepare(
            'INSERT INTO cruxes (
                trail_id, name, description, description_en, sort_order, image_path, video_path
             ) VALUES (
                :trail_id, :name, :description, :description_en, :sort_order, :image_path, :video_path
             )
             RETURNING id'
        );
        $statement->execute([
            'trail_id' => $crux->getTrailId(),
            'name' => $crux->getName(),
            'description' => $crux->getDescription(),
            'description_en' => $crux->getDescriptionEn(),
            'sort_order' => $crux->getSortOrder(),
            'image_path' => $crux->getImagePath(),
            'video_path' => $crux->getVideoPath(),
        ]);

        $crux->setId((int) $statement->fetchColumn());
    }

    public function update(Crux $crux): void
    {
        if ($crux->getId() === null) {
            throw new InvalidArgumentException('Nie można zaktualizować cruxu bez id.');
        }

        $statement = $this->database->prepare(
            'UPDATE cruxes
             SET trail_id = :trail_id,
                 name = :name,
                 description = :description,
                 description_en = :description_en,
                 sort_order = :sort_order,
                 image_path = :image_path,
                 video_path = :video_path,
                 updated_at = CURRENT_TIMESTAMP
             WHERE id = :id'
        );
        $statement->execute([
            'id' => $crux->getId(),
            'trail_id' => $crux->getTrailId(),
            'name' => $crux->getName(),
            'description' => $crux->getDescription(),
            'description_en' => $crux->getDescriptionEn(),
            'sort_order' => $crux->getSortOrder(),
            'image_path' => $crux->getImagePath(),
            'video_path' => $crux->getVideoPath(),
        ]);
    }

    public function delete(int $id): void
    {
        $statement = $this->database->prepare(
            'DELETE FROM cruxes WHERE id = :id'
        );
        $statement->execute(['id' => $id]);
    }

    /** @param array<string, mixed> $row */
    private function mapRowToCrux(array $row): Crux
    {
        return new Crux(
            (int) $row['id'],
            (int) $row['trail_id'],
            (string) $row['name'],
            $row['description'] === null ? null : (string) $row['description'],
            (int) $row['sort_order'],
            $row['image_path'] === null ? null : (string) $row['image_path'],
            $row['video_path'] === null ? null : (string) $row['video_path'],
            new DateTimeImmutable((string) $row['created_at']),
            new DateTimeImmutable((string) $row['updated_at']),
            ($row['description_en'] ?? null) === null || $row['description_en'] === ''
                ? null
                : (string) $row['description_en'],
        );
    }
}
