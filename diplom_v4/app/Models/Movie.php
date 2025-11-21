<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Модель фильма
 */
class Movie extends Model
{
    protected $fillable = [
        'title',
        'description',
        'duration', // предполагается, что это число (например, минуты)
        'country',
        'poster_url',
    ];
    protected $casts = [
        'duration' => 'integer',
    ];
    /**
     * Связь с показами фильма
     */
    public function screenings(): HasMany
    {
        return $this->hasMany(Screening::class);
    }
}