<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Surah extends Model
{
    // Fields that can be created/updated in bulk.
    protected $fillable = [
        'number',
        'name_ar',
        'name_en',
        'ayahs_count',
    ];

    // One surah has many ayahs.
    public function ayahs(): HasMany
    {
        return $this->hasMany(Ayah::class);
    }
}
