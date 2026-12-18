<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    protected $fillable = [
        'user_id',
        'schedule_id',
        'kode_booking',
        'total_harga',
        'status',
    ];

    // Booking ini milik satu user
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Booking ini merujuk ke satu jadwal
    public function schedule(): BelongsTo
    {
        return $this->belongsTo(Schedule::class);
    }

    // Satu booking punya banyak baris detail kursi
    public function seats(): HasMany
    {
        return $this->hasMany(BookingSeat::class);
    }
}