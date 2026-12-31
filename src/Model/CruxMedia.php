<?php

declare(strict_types=1);

namespace App\Model;

use DateTimeImmutable;

final class CruxMedia
{
    public const KIND_MAIN_IMAGE = 'main_image';
    public const KIND_GALLERY_IMAGE = 'gallery_image';
    public const KIND_VIDEO = 'video';

    public function __construct(
        private ?int $id,
        private int $cruxId,
        private string $kind,
        private string $path,
        private ?string $alt = null,
        private int $sortOrder = 1,
        private ?DateTimeImmutable $createdAt = null,
        private ?int $startSeconds = null,
        private ?int $endSeconds = null,
    ) {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(int $id): void
    {
        $this->id = $id;
    }

    public function getCruxId(): int
    {
        return $this->cruxId;
    }

    public function getKind(): string
    {
        return $this->kind;
    }

    public function getPath(): string
    {
        return $this->path;
    }

    public function getAlt(): ?string
    {
        return $this->alt;
    }

    public function getSortOrder(): int
    {
        return $this->sortOrder;
    }

    public function getCreatedAt(): ?DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getStartSeconds(): ?int
    {
        return $this->startSeconds;
    }

    public function getEndSeconds(): ?int
    {
        return $this->endSeconds;
    }
}
