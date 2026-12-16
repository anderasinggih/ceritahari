<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Guest extends Model
{
    protected $fillable = [
        'invitation_id',
        'name',
        'slug_token',
        'phone',
        'group_label',
        'quota',
        'rsvp_status',
        'attending_count',
        'rsvp_session',
        'rsvp_note',
        'rsvp_at',
        'checked_in_at',
        'checkin_token',
    ];

    protected function casts(): array
    {
        return [
            'quota' => 'integer',
            'attending_count' => 'integer',
            'rsvp_at' => 'datetime',
            'checked_in_at' => 'datetime',
        ];
    }

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }

    public function wishes(): HasMany
    {
        return $this->hasMany(Wish::class);
    }
}
