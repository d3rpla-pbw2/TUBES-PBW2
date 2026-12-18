<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Kolom yang diizinkan diisi lewat kode
    protected $fillable = [
        'name',
        'email',
        'password',
        'no_hp',
        'role',
    ];

    // Kolom yang disembunyikan saat data user diubah ke array/JSON
    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed', // Otomatis meng-hash password
        ];
    }

    // Satu user bisa punya banyak transaksi booking
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}