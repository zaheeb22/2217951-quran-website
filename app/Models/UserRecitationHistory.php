<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserRecitationHistory extends Model
{
    // We keep only explicit played_at timestamp, so no default created_at/updated_at.
    public $timestamps = false;

    // Fields used for storing one playback event.
    protected $fillable = [
        'user_id',
        'edition_identifier',
        'surah_number',
        'ayahs_count',
        'played_at',
    ];

    // Cast played_at for easier date formatting.
    protected function casts(): array
    {
        return [
            'played_at' => 'datetime',
        ];
    }

    // Playback record belongs to one user.
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
