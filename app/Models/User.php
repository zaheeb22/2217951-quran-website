<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Fields allowed for mass assignment.
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    // Hide sensitive fields in arrays/JSON.
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Type casting for attributes.
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // One user has one preference record.
    public function preference(): HasOne
    {
        return $this->hasOne(UserPreference::class);
    }

    // One user can save many favorite surahs.
    public function favoriteSurahs(): HasMany
    {
        return $this->hasMany(UserFavoriteSurah::class);
    }

    // One user can save many favorite ayahs.
    public function favoriteAyahs(): HasMany
    {
        return $this->hasMany(UserFavoriteAyah::class);
    }

    // One user can save many bookmark notes.
    public function ayahBookmarks(): HasMany
    {
        return $this->hasMany(UserAyahBookmark::class);
    }

    // One user can have many recitation history entries.
    public function recitationHistories(): HasMany
    {
        return $this->hasMany(UserRecitationHistory::class);
    }

    // Helper to check if user is admin.
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
