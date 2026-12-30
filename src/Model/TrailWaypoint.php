<?php

declare(strict_types=1);

namespace App\Model;

final class TrailWaypoint
{
    public function __construct(
        private ?int $id,
        private int $trailId,
        private string $name,
        private float $latitude,
        private float $longitude,
        private ?int $elevationM,
        private int $sortOrder,
    ) {
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getTrailId(): int
    {
        return $this->trailId;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getLatitude(): float
    {
        return $this->latitude;
    }

    public function getLongitude(): float
    {
        return $this->longitude;
    }

    public function getElevationM(): ?int
    {
        return $this->elevationM;
    }

    public function getSortOrder(): int
    {
        return $this->sortOrder;
    }
}
