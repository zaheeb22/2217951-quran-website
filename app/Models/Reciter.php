<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reciter extends Model
{
    // Reciter fields used for API cache and fallback playback.
    protected $fillable = [
        'identifier',
        'name',
        'language',
        'recitation_type',
        'stream_url',
        'is_live',
    ];

    // Cast database types to native PHP types.
    protected function casts(): array
    {
        return [
            'is_live' => 'boolean',
        ];
    }
}
