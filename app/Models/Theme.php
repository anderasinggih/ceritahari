<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Theme extends Model
{
    protected $fillable = [
        'code',
        'name',
        'slug',
        'event_type_id',
        'preview_image_path',
        'style_token',
        'layout_style',
        'opening_variant',
        'overlay_variant',
        'section_order_json',
        'slide_bg_mode',
        'ribbon_variant',
        'cover_layout',
        'card_elevation',
        'animation_variant',
        'map_style_variant',
        'default_sections_json',
        'tier_level',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'section_order_json' => 'array',
            'default_sections_json' => 'array',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function eventType(): BelongsTo
    {
        return $this->belongsTo(EventType::class);
    }

    public function invitations(): HasMany
    {
        return $this->hasMany(Invitation::class);
    }
}
