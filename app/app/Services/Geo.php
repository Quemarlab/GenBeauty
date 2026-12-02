<?php

namespace App\Services;

use App\Models\Setting;

class Geo
{
    /**
     * Approximate outline of Kigali City province as [lat, lng] pairs (simplified — NOT survey-accurate).
     * Managers can replace it in Admin → Site settings → Pricing & travel (GeoJSON-style list) if the edges matter.
     */
    public const KIGALI_DEFAULT = [
        [-1.775, 30.010], [-1.760, 30.120], [-1.795, 30.270], [-1.950, 30.305],
        [-2.050, 30.255], [-2.105, 30.150], [-2.095, 30.000], [-2.005, 29.940], [-1.885, 29.950],
    ];

    /** Is the point inside Kigali? (ray-casting point-in-polygon) */
    public function inKigali(float $lat, float $lng): bool
    {
        $poly = Setting::get('geo.kigali_polygon') ?: self::KIGALI_DEFAULT;
        $inside = false;
        for ($i = 0, $j = count($poly) - 1; $i < count($poly); $j = $i++) {
            [$yi, $xi] = $poly[$i];
            [$yj, $xj] = $poly[$j];
            if ((($yi > $lat) !== ($yj > $lat)) && ($lng < ($xj - $xi) * ($lat - $yi) / (($yj - $yi) ?: 1e-12) + $xi)) {
                $inside = ! $inside;
            }
        }

        return $inside;
    }

    /** Straight-line distance in km (haversine). Road distance is shown to the client by the map; this is a server-side sanity value. */
    public function distanceKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $r = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) ** 2 + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return round($r * 2 * asin(sqrt($a)), 1);
    }

    /** Rwanda's rough bounding box — rejects obviously fake coordinates. */
    public function inRwanda(float $lat, float $lng): bool
    {
        return $lat >= -2.9 && $lat <= -1.0 && $lng >= 28.8 && $lng <= 30.95;
    }
}
