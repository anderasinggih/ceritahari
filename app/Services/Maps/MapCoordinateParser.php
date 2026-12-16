<?php

namespace App\Services\Maps;

class MapCoordinateParser
{
    public static function parseFromUrl(?string $url): ?array
    {
        if ($url === null || trim($url) === '') {
            return null;
        }

        $patterns = [
            '/@(-?\d{1,2}\.\d+),(-?\d{1,3}\.\d+)/',
            '/[?&](?:q|ll|destination)=(-?\d{1,2}\.\d+),(-?\d{1,3}\.\d+)/',
            '/!3d(-?\d{1,2}\.\d+)!4d(-?\d{1,3}\.\d+)/',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $url, $matches) === 1) {
                $lat = (float) $matches[1];
                $lng = (float) $matches[2];
                if ($lat >= -90.0 && $lat <= 90.0 && $lng >= -180.0 && $lng <= 180.0) {
                    return [
                        'latitude' => round($lat, 7),
                        'longitude' => round($lng, 7),
                    ];
                }
            }
        }

        return null;
    }
}
