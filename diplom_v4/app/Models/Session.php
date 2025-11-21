<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Модель сеанса/расписания спектакля
 */
class Session extends Model
{
    use HasFactory;

    public $timestamps = false; // отключение автоматических timestamp

    protected $fillable = ['start', 'hall_id', 'movie_id'];

    // Если планируется использовать массивы в этих полях:
    // protected $casts = [
    //     'selected_seats' => 'array',
    //     'seance_seats' => 'array',
    // ];

    /**
     * Связь с фильмом
     */
    public function movie(): BelongsTo
    {
        return $this->belongsTo(Movie::class);
    }

    /**
     * Связь с залом
     */
    public function hall(): BelongsTo
    {
        return $this->belongsTo(Hall::class);
    }

    /**
     * Связь с билетами для этого сеанса
     */
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class, 'session_id');
    }
}