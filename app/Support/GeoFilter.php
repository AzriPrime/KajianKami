<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rule;

class GeoFilter
{
    public static function rules(): array
    {
        return [
            'near_lat' => ['nullable', 'required_with:near_lon', 'numeric', 'between:-90,90'],
            'near_lon' => ['nullable', 'required_with:near_lat', 'numeric', 'between:-180,180'],
            'radius' => ['nullable', Rule::in([1, 5, 10, 25])],
        ];
    }

    public static function active(array $filters): bool
    {
        return isset($filters['near_lat'], $filters['near_lon']);
    }

    public static function apply(Builder $query, array $filters, string $latitude, string $longitude): Builder
    {
        $lat = (float) $filters['near_lat'];
        $lon = (float) $filters['near_lon'];
        $radius = (int) ($filters['radius'] ?? 10);
        // Clamp protects acos from floating point drift near identical points.
        $distance = "6371.0088 * acos(LEAST(1.0, GREATEST(-1.0, sin(radians(?)) * sin(radians($latitude)) + cos(radians(?)) * cos(radians($latitude)) * cos(radians($longitude) - radians(?)))))";
        $bindings = [$lat, $lat, $lon];

        return $query->selectRaw("$distance AS distance_km", $bindings)
            ->whereRaw("$distance <= ?", [...$bindings, $radius])
            ->orderBy('distance_km');
    }
}
