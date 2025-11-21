<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Модель зала кинотеатра
 */
class Hall extends Model
{
    protected $fillable = [
        'name',
        'rows',
        'seats_per_row',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Множество сидений в зале
     */
    public function seats(): HasMany
    {
        return $this->hasMany(Seat::class);
    }

    /**
     * Множество показов в данном зале
     */
    public function screenings(): HasMany
    {
        return $this->hasMany(Screening::class);
    }

    /**
     * Цена, связанная с залом
     */
    public function price(): HasOne
    {
        return $this->hasOne(Price::class);
    }
}