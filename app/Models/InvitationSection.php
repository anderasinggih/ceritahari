<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvitationSection extends Model
{
    protected $fillable = [
        'invitation_id',
        'section_key',
        'title',
        'content_json',
        'is_enabled',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'content_json' => 'array',
            'is_enabled' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }
}
