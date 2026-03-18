<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserFavoriteAyah extends Model
{
    // Stores a user's favorite ayah references.
    protected $fillable = [
        'user_id',
        'surah_number',
        'ayah_number',
    ];

    // Favorite item belongs to one user.
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
