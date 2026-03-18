<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserFavoriteSurah extends Model
{
    // Stores a user's favorite surah numbers.
    protected $fillable = [
        'user_id',
        'surah_number',
    ];

    // Favorite item belongs to one user.
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
