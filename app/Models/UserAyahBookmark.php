<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserAyahBookmark extends Model
{
    // Stores bookmark notes written by each user.
    protected $fillable = [
        'user_id',
        'surah_number',
        'ayah_number',
        'note',
    ];

    // Bookmark belongs to one user.
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
