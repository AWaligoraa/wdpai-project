<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\CruxMedia;
use DateTimeImmutable;
use PDO;

final class CruxMediaRepository
{
    public function __construct(private PDO $database)
    {
    }

    /** @return list<CruxMedia> */
    public function findByCruxId(int $cruxId): array
    {
        $statement = $this->database->prepare(
            'SELECT id, crux_id, kind, path, alt, sort_order, start_seconds, end_seconds, created_at
             FROM crux_media
             WHERE crux_id = :crux_id
             ORDER BY kind ASC, sort_order ASC, id ASC'
        );
        $statement->bindValue('crux_id', $cruxId, PDO::PARAM_INT);
        $statement->execute();

        $media = [];
        foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
            $media[] = $this->mapRow($row);
        }

        return $media;
    }

    public function find(int $id): ?CruxMedia
    {
        $statement = $this->database->prepare(
            'SELECT id, crux_id, kind, path, alt, sort_order, start_seconds, end_seconds, created_at
             FROM crux_media
             WHERE id = :id'
        );
        $statement->bindValue('id', $id, PDO::PARAM_INT);
        $statement->execute();

        $row = $statement->fetch(PDO::FETCH_ASSOC);

        return $row === false ? null : $this->mapRow($row);
    }

    public function findMainImage(int $cruxId): ?CruxMedia
    {
        $statement = $this->database->prepare(
            'SELECT id, crux_id, kind, path, alt, sort_order, start_seconds, end_seconds, created_at
             FROM crux_media
             WHERE crux_id = :crux_id AND kind = :kind
             LIMIT 1'
        );
        $statement->execute([
            'crux_id' => $cruxId,
            'kind' => CruxMedia::KIND_MAIN_IMAGE,
        ]);

        $row = $statement->fetch(PDO::FETCH_ASSOC);

        return $row === false ? null : $this->mapRow($row);
    }

    public function nextSortOrder(int $cruxId, string $kind): int
    {
        $statement = $this->database->prepare(
            'SELECT COALESCE(MAX(sort_order), 0) + 1
             FROM crux_media
             WHERE crux_id = :crux_id AND kind = :kind'
        );
        $statement->execute([
            'crux_id' => $cruxId,
            'kind' => $kind,
        ]);

        return (int) $statement->fetchColumn();
    }

    public function save(CruxMedia $media): void
    {
        $statement = $this->database->prepare(
            'INSERT INTO crux_media (crux_id, kind, path, alt, sort_order, start_seconds, end_seconds)
             VALUES (:crux_id, :kind, :path, :alt, :sort_order, :start_seconds, :end_seconds)
             RETURNING id'
        );
        $statement->execute([
            'crux_id' => $media->getCruxId(),
            'kind' => $media->getKind(),
            'path' => $media->getPath(),
            'alt' => $media->getAlt(),
            'sort_order' => $media->getSortOrder(),
            'start_seconds' => $media->getStartSeconds(),
            'end_seconds' => $media->getEndSeconds(),
        ]);

        $media->setId((int) $statement->fetchColumn());
    }

    public function delete(int $id): void
    {
        $statement = $this->database->prepare(
            'DELETE FROM crux_media WHERE id = :id'
        );
        $statement->execute(['id' => $id]);
    }

    public function findVideo(int $cruxId): ?CruxMedia
    {
        $statement = $this->database->prepare(
            'SELECT id, crux_id, kind, path, alt, sort_order, start_seconds, end_seconds, created_at
             FROM crux_media
             WHERE crux_id = :crux_id AND kind = :kind
             LIMIT 1'
        );
        $statement->execute([
            'crux_id' => $cruxId,
            'kind' => CruxMedia::KIND_VIDEO,
        ]);

        $row = $statement->fetch(PDO::FETCH_ASSOC);

        return $row === false ? null : $this->mapRow($row);
    }

    public function deleteMainImage(int $cruxId): void
    {
        $this->deleteByKind($cruxId, CruxMedia::KIND_MAIN_IMAGE);
    }

    public function deleteVideo(int $cruxId): void
    {
        $this->deleteByKind($cruxId, CruxMedia::KIND_VIDEO);
    }

    private function deleteByKind(int $cruxId, string $kind): void
    {
        $statement = $this->database->prepare(
            'DELETE FROM crux_media
             WHERE crux_id = :crux_id AND kind = :kind'
        );
        $statement->execute([
            'crux_id' => $cruxId,
            'kind' => $kind,
        ]);
    }

    /** @param array<string, mixed> $row */
    private function mapRow(array $row): CruxMedia
    {
        return new CruxMedia(
            (int) $row['id'],
            (int) $row['crux_id'],
            (string) $row['kind'],
            (string) $row['path'],
            $row['alt'] === null ? null : (string) $row['alt'],
            (int) $row['sort_order'],
            new DateTimeImmutable((string) $row['created_at']),
            $row['start_seconds'] === null ? null : (int) $row['start_seconds'],
            $row['end_seconds'] === null ? null : (int) $row['end_seconds'],
        );
    }
}
