<?php

declare(strict_types=1);

namespace App\Model;

/**
 * Przykład pod PDO::FETCH_CLASS.
 * Właściwości muszą być publiczne i nazywać się jak kolumny SQL.
 * To NIE jest pełna encja domenowa — brak prywatnych pól i konstruktora.
 */
final class TrailRow
{
    public mixed $id = null;
    public mixed $name = null;
    public mixed $region = null;
    public mixed $description = null;
    public mixed $description_en = null;
    public mixed $length_km = null;
    public mixed $elevation_m = null;
    public mixed $duration_hours = null;
    public mixed $exposure = null;
    public mixed $technical = null;
    public mixed $fitness = null;
    public mixed $has_hut = null;
    public mixed $image_path = null;
    public mixed $image_alt = null;
    public mixed $created_at = null;
    public mixed $updated_at = null;
}
