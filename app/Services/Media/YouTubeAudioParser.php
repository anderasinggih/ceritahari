<?php

namespace App\Services\Media;

use InvalidArgumentException;

class YouTubeAudioParser
{
    public static function extractVideoId(?string $url): ?string
    {
        if ($url === null || trim($url) === '') {
            return null;
        }

        $trimmed = trim($url);

        if (preg_match('/^[a-zA-Z0-9_-]{11}$/', $trimmed) === 1) {
            return $trimmed;
        }

        $patterns = [
            '/(?:youtube\.com\/watch\?(?:.*&)?v=)([a-zA-Z0-9_-]{11})/i',
            '/(?:youtu\.be\/)([a-zA-Z0-9_-]{11})/i',
            '/(?:youtube\.com\/embed\/)([a-zA-Z0-9_-]{11})/i',
            '/(?:youtube\.com\/shorts\/)([a-zA-Z0-9_-]{11})/i',
            '/(?:music\.youtube\.com\/watch\?(?:.*&)?v=)([a-zA-Z0-9_-]{11})/i',
        ];

        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $trimmed, $matches) === 1) {
                return $matches[1];
            }
        }

        throw new InvalidArgumentException('Tautan YouTube tidak valid. Gunakan link video YouTube seperti https://www.youtube.com/watch?v=... atau https://youtu.be/...');
    }

    public static function toStartSeconds(int $minutes, int $seconds): int
    {
        $safeMin = max(0, min(600, $minutes));
        $safeSec = max(0, min(59, $seconds));

        return ($safeMin * 60) + $safeSec;
    }

    public static function splitSeconds(int $totalSeconds): array
    {
        $safe = max(0, $totalSeconds);

        return [
            'minutes' => intdiv($safe, 60),
            'seconds' => $safe % 60,
        ];
    }
}
