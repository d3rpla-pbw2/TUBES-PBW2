<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ShuttleRoute extends Model
{
    // Nama tabel di database ditulis manual karena nama class adalah ShuttleRoute
    protected $table = 'routes';

    protected $fillable = [
        'kota_asal',
        'kota_tujuan',
        'titik_jemput',
        'titik_turun',
        'estimasi_durasi',
    ];

    // Satu rute punya banyak jadwal keberangkatan
    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class, 'route_id');
    }
}
