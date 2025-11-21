<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Модель билета
 */
class Ticket extends Model
{
    protected $fillable = [
        'screening_id',
        'seat_id',
        'qr_code',
    ];

    /**
     * Связь с сеансом
     */
    public function screening(): BelongsTo
    {
        return $this->belongsTo(Screening::class);
    }

    /**
     * Связь с местом
     */
    public function seat(): BelongsTo
    {
        return $this->belongsTo(Seat::class);
    }
}