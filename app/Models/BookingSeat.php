<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingSeat extends Model
{
    protected $fillable = [
        'booking_id',
        'schedule_id',
        'nomor_kursi',
        'nama_penumpang',
    ];

    // Detail kursi ini milik satu booking
    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    // Detail kursi ini merujuk ke satu jadwal
    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }
}