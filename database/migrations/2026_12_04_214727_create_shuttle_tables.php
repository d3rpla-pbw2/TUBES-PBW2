<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1. Tabel rute perjalanan
        Schema::create('routes', function (Blueprint $table) {
            $table->id();
            $table->string('kota_asal');
            $table->string('kota_tujuan');
            $table->string('titik_jemput');
            $table->string('titik_turun');
            $table->string('estimasi_durasi'); // contoh: "3 Jam"
            $table->timestamps();
        });

        // 2. Tabel jadwal keberangkatan per rute
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('route_id')->constrained('routes')->cascadeOnDelete();
            $table->date('tanggal_berangkat');
            $table->time('jam_berangkat');
            $table->unsignedInteger('harga');
            $table->unsignedInteger('kapasitas_kursi')->default(8);
            $table->string('kode_armada', 30);
            $table->timestamps();
        });

        // 3. Tabel transaksi reservasi tiket
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('schedule_id')->constrained('schedules')->cascadeOnDelete();
            $table->string('kode_booking')->unique();
            $table->unsignedInteger('total_harga');
            $table->enum('status', ['pending', 'paid', 'cancelled'])->default('pending');
            $table->timestamps();
        });

        // 4. Tabel kursi yang dipesan pada tiap booking
        Schema::create('booking_seats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->foreignId('schedule_id')->constrained('schedules')->cascadeOnDelete();
            $table->string('nomor_kursi', 10);
            $table->string('nama_penumpang');
            $table->timestamps();

            // Mencegah kursi yang sama dipakai dua kali pada jadwal yang sama di level database
            $table->unique(['schedule_id', 'nomor_kursi']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking_seats');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('schedules');
        Schema::dropIfExists('routes');
    }
};