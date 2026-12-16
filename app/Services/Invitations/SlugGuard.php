<?php

namespace App\Services\Invitations;

class SlugGuard
{
    public const RESERVED = [
        'admin',
        'dashboard',
        'login',
        'register',
        'logout',
        'orders',
        'invitations',
        'preview',
        'api',
        'up',
        'storage',
        'build',
        'assets',
        'rsvp',
        'wishes',
        'checkin',
        'checkout',
        'demo',
        'settings',
        'packages',
        'promos',
        'themes',
    ];

    public static function isReserved(string $slug): bool
    {
        return in_array(strtolower(trim($slug)), self::RESERVED, true);
    }
}
