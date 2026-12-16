<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WishReaction extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'wish_id',
        'emoji',
        'visitor_hash',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function wish(): BelongsTo
    {
        return $this->belongsTo(Wish::class);
    }
}
