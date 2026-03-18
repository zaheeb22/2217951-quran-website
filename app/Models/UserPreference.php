<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserPreference extends Model
{
    // User-level defaults for reciter, prayer method, and location.
    protected $fillable = [
        'user_id',
        'default_reciter_identifier',
        'prayer_method',
        'latitude',
        'longitude',
    ];

    // Preference belongs to exactly one user.
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
