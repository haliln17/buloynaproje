<?php
declare(strict_types=1);

namespace App\Helpers;

class Haversine
{
    private const EARTH_RADIUS_KM = 6371;

    /**
     * İki koordinat arasındaki mesafeyi km cinsinden hesaplar.
     */
    public static function distance(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat / 2) ** 2
           + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return self::EARTH_RADIUS_KM * $c;
    }

    /**
     * MySQL'de Haversine ile yakın ilan sorgusunun SQL parçası.
     *
     * Kullanım:
     *   $sql = "SELECT *, " . Haversine::sqlExpression(':lat', ':lng') . " AS distance_km
     *           FROM listings
     *           HAVING distance_km <= :radius
     *           ORDER BY distance_km ASC";
     */
    public static function sqlExpression(string $latParam = ':lat', string $lngParam = ':lng'): string
    {
        return "(
            6371 * ACOS(
                LEAST(1.0, COS(RADIANS({$latParam}))
                * COS(RADIANS(lat))
                * COS(RADIANS(lng) - RADIANS({$lngParam}))
                + SIN(RADIANS({$latParam}))
                * SIN(RADIANS(lat)))
            )
        )";
    }

    /**
     * Koordinatı belirtilen metre hassasiyetine yuvarlayarak gizlilik sağlar.
     * Örn: precision=2 -> ~2-3 km hata payı
     */
    public static function obscure(float $coord, int $precision = 2): float
    {
        return round($coord, $precision);
    }
}
