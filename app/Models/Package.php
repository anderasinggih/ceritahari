<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Package extends Model
{
    protected $fillable = [
        'code',
        'name',
        'slug',
        'tagline',
        'price',
        'active_days',
        'max_guests',
        'max_gallery_photos',
        'allow_custom_music',
        'allow_youtube_music',
        'allow_cover_video',
        'allow_rsvp',
        'allow_digital_gift',
        'allow_qr_checkin',
        'remove_branding',
        'allowed_theme_tiers_json',
        'is_featured',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'active_days' => 'integer',
            'max_guests' => 'integer',
            'max_gallery_photos' => 'integer',
            'allow_custom_music' => 'boolean',
            'allow_youtube_music' => 'boolean',
            'allow_cover_video' => 'boolean',
            'allow_rsvp' => 'boolean',
            'allow_digital_gift' => 'boolean',
            'allow_qr_checkin' => 'boolean',
            'remove_branding' => 'boolean',
            'allowed_theme_tiers_json' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function promos(): BelongsToMany
    {
        return $this->belongsToMany(Promo::class, 'promo_packages');
    }

    public function invitations(): HasMany
    {
        return $this->hasMany(Invitation::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function allowsThemeTier(string $tier): bool
    {
        return in_array($tier, $this->allowed_theme_tiers_json ?? [], true);
    }
}
