<?php

namespace App\Support;

/**
 * Jarak garis lurus antara dua titik di permukaan bumi dengan rumus Haversine.
 *
 * Ini jarak "terbang burung", bukan jarak tempuh di jalan.
 */
class Haversine
{
    /** Rata-rata jari-jari bumi dalam kilometer. */
    public const EARTH_RADIUS_KM = 6371.0;

    /**
     * Jarak dalam kilometer antara titik (lat1, lng1) dan (lat2, lng2), semua dalam derajat.
     */
    public static function distanceKm(float $latitude1, float $longitude1, float $latitude2, float $longitude2): float
    {
        $deltaLatitude = deg2rad($latitude2 - $latitude1);
        $deltaLongitude = deg2rad($longitude2 - $longitude1);

        $a = sin($deltaLatitude / 2) ** 2
            + cos(deg2rad($latitude1)) * cos(deg2rad($latitude2)) * sin($deltaLongitude / 2) ** 2;

        return self::EARTH_RADIUS_KM * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }

    /**
     * Format jarak untuk ditampilkan: "850 m" di bawah 1 km, selain itu "2,4 km".
     */
    public static function format(float $kilometers): string
    {
        if ($kilometers < 1) {
            return number_format(round($kilometers * 1000 / 10) * 10, 0, ',', '.').' m';
        }

        return number_format($kilometers, 1, ',', '.').' km';
    }
}
