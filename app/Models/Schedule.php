<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Schedule extends Model
{
    protected $fillable = [
        'route_id',
        'tanggal_berangkat',
        'jam_berangkat',
        'harga',
        'kapasitas_kursi',
        'kode_armada',
    ];

    // Jadwal ini milik satu rute
    public function route(): BelongsTo
    {
        return $this->belongsTo(ShuttleRoute::class, 'route_id');
    }

    // Jadwal ini punya banyak data booking
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    // Jadwal ini punya banyak data kursi yang dipesan
    public function bookedSeats(): HasMany
    {
        return $this->hasMany(BookingSeat::class);
    }
}