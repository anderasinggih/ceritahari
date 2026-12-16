<?php

namespace App\Services\Invitations;

use App\Models\Wish;
use App\Models\WishReaction;

class WishReactionService
{
    public const ALLOWED_EMOJIS = [
        'heart' => '❤️',
        'pray' => '🤲',
        'party' => '🎉',
        'clap' => '👏',
        'smile' => '😊',
    ];

    public function toggle(Wish $wish, string $emojiKey, string $visitorHash): array
    {
        $existing = WishReaction::query()
            ->where('wish_id', $wish->id)
            ->where('emoji', $emojiKey)
            ->where('visitor_hash', $visitorHash)
            ->first();

        if ($existing !== null) {
            $existing->delete();
            $active = false;
        } else {
            WishReaction::query()->create([
                'wish_id' => $wish->id,
                'emoji' => $emojiKey,
                'visitor_hash' => $visitorHash,
                'created_at' => now(),
            ]);
            $active = true;
        }

        return [
            'active' => $active,
            'counts' => $this->countsForWish($wish->id),
        ];
    }

    public function countsForWish(int $wishId): array
    {
        $grouped = WishReaction::query()
            ->where('wish_id', $wishId)
            ->selectRaw('emoji, COUNT(*) as total')
            ->groupBy('emoji')
            ->pluck('total', 'emoji')
            ->all();

        $result = [];
        foreach (array_keys(self::ALLOWED_EMOJIS) as $key) {
            $result[$key] = (int) ($grouped[$key] ?? 0);
        }

        return $result;
    }

    public static function visitorHash(string $ip, string $userAgent): string
    {
        return hash('sha256', $ip.'|'.substr($userAgent, 0, 160));
    }
}
