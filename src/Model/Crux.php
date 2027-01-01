<?php

declare(strict_types=1);

namespace App\Model;

use DateTimeImmutable;

final class Crux
{
    public function __construct(
        private ?int $id,
        private int $trailId,
        private string $name,
        private ?string $description,
        private int $sortOrder = 1,
        private ?string $imagePath = null,
        private ?string $videoPath = null,
        private ?DateTimeImmutable $createdAt = null,
        private ?DateTimeImmutable $updatedAt = null,
        private ?string $descriptionEn = null,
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

    public function getTrailId(): int
    {
        return $this->trailId;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getDescriptionEn(): ?string
    {
        return $this->descriptionEn;
    }

    public function descriptionForLocale(string $locale): ?string
    {
        if ($locale === 'en') {
            $english = trim((string) $this->descriptionEn);
            if ($english !== '') {
                return $english;
            }
        }

        $polish = trim((string) $this->description);

        return $polish === '' ? null : $polish;
    }

    public function getSortOrder(): int
    {
        return $this->sortOrder;
    }

    public function getImagePath(): ?string
    {
        return $this->imagePath;
    }

    public function getVideoPath(): ?string
    {
        return $this->videoPath;
    }

    public function getCreatedAt(): ?DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?DateTimeImmutable
    {
        return $this->updatedAt;
    }
}
