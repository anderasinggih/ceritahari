<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wish extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'invitation_id',
        'guest_id',
        'sender_name',
        'message',
        'is_approved',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'is_approved' => 'boolean',
            'created_at' => 'datetime',
        ];
    }

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }

    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }

    public function reactions(): HasMany
    {
        return $this->hasMany(WishReaction::class);
    }
}
