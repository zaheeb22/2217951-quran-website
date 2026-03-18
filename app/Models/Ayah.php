<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ayah extends Model
{
    // Fields that can be created/updated in bulk.
    protected $fillable = [
        'surah_id',
        'ayah_number',
        'text_ar',
        'text_en',
    ];

    // Each ayah belongs to one surah.
    public function surah(): BelongsTo
    {
        return $this->belongsTo(Surah::class);
    }
}
