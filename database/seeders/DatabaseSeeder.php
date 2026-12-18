<?php

namespace Database\Seeders;

use App\Models\Schedule;
use App\Models\ShuttleRoute;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat akun Admin Operasional
        User::updateOrCreate(
            ['email' => 'admin@shuttle.test'],
            [
                'name' => 'Admin Shuttle',
                'password' => Hash::make('password123'),
                'no_hp' => '081200000001',
                'role' => 'admin',
            ]
        );

        // 2. Buat akun Penumpang contoh
        User::updateOrCreate(
            ['email' => 'penumpang@shuttle.test'],
            [
                'name' => 'Budi Santoso',
                'password' => Hash::make('password123'),
                'no_hp' => '081200000002',
                'role' => 'penumpang',
            ]
        );

        // 3. Buat 2 rute contoh
        $rute1 = ShuttleRoute::create([
            'kota_asal' => 'Bandung',
            'kota_tujuan' => 'Jakarta',
            'titik_jemput' => 'Dipatiukur Pool',
            'titik_turun' => 'Semanggi / Blok M',
            'estimasi_durasi' => '3 Jam',
        ]);

        $rute2 = ShuttleRoute::create([
            'kota_asal' => 'Bandung',
            'kota_tujuan' => 'Cirebon',
            'titik_jemput' => 'Pasteur Pool',
            'titik_turun' => 'Cipto Mangunkusumo',
            'estimasi_durasi' => '2.5 Jam',
        ]);

        // 4. Buat jadwal keberangkatan hari ini dan besok
        Schedule::create([
            'route_id' => $rute1->id,
            'tanggal_berangkat' => now()->toDateString(),
            'jam_berangkat' => '08:00:00',
            'harga' => 110000,
            'kapasitas_kursi' => 8,
            'kode_armada' => 'SH-BDG-01',
        ]);

        Schedule::create([
            'route_id' => $rute1->id,
            'tanggal_berangkat' => now()->addDay()->toDateString(),
            'jam_berangkat' => '13:30:00',
            'harga' => 115000,
            'kapasitas_kursi' => 8,
            'kode_armada' => 'SH-BDG-02',
        ]);

        Schedule::create([
            'route_id' => $rute2->id,
            'tanggal_berangkat' => now()->toDateString(),
            'jam_berangkat' => '10:00:00',
            'harga' => 95000,
            'kapasitas_kursi' => 8,
            'kode_armada' => 'SH-CRB-01',
        ]);
    }
}