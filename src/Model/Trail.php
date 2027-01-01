<?php

declare(strict_types=1);

namespace App\Model;

use App\ValueObject\Exposure;
use DateTimeImmutable;

/**
 * Entity — reprezentuje rekord z tabeli trails, ma tożsamość (id)
 * i może zawierać prostą logikę domenową.
 */
final class Trail
{
    public function __construct(
        private ?int $id,
        private string $name,
        private ?string $region,
        private ?string $description,
        private float $lengthKm,
        private int $elevationM,
        private ?float $durationHours,
        private string $exposure,
        private int $technical,
        private int $fitness,
        private bool $hasHut,
        private ?string $imagePath = null,
        private ?string $imageAlt = null,
        private ?string $gpxPath = null,
        private ?DateTimeImmutable $createdAt = null,
        private ?DateTimeImmutable $updatedAt = null,
        private int $cruxCount = 0,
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

    public function getName(): string
    {
        return $this->name;
    }

    public function getRegion(): ?string
    {
        return $this->region;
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

    public function getLengthKm(): float
    {
        return $this->lengthKm;
    }

    public function getElevationM(): int
    {
        return $this->elevationM;
    }

    public function getDurationHours(): ?float
    {
        return $this->durationHours;
    }

    public function getExposure(): string
    {
        return $this->exposure;
    }

    public function getExposureLabel(): string
    {
        return (new Exposure($this->exposure))->label();
    }

    public function getShortDescription(int $length = 80, ?string $locale = null): string
    {
        $description = trim((string) ($locale === null
            ? $this->description
            : $this->descriptionForLocale($locale)));

        if ($description === '') {
            return '';
        }

        if (mb_strlen($description) <= $length) {
            return $description;
        }

        return mb_substr($description, 0, $length) . '...';
    }

    public function getTechnical(): int
    {
        return $this->technical;
    }

    public function getFitness(): int
    {
        return $this->fitness;
    }

    public function hasHut(): bool
    {
        return $this->hasHut;
    }

    public function getImagePath(): ?string
    {
        return $this->imagePath;
    }

    public function getImageAlt(): ?string
    {
        return $this->imageAlt;
    }

    public function getGpxPath(): ?string
    {
        return $this->gpxPath;
    }

    public function getCreatedAt(): ?DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function getCruxCount(): int
    {
        return $this->cruxCount;
    }
}
