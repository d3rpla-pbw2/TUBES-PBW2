<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Menambahkan kolom nomor HP dan peran pengguna ke tabel users
        Schema::table('users', function (Blueprint $table) {
            $table->string('no_hp', 20)->nullable()->after('email');
            $table->enum('role', ['admin', 'penumpang'])->default('penumpang')->after('no_hp');
        });
    }

    public function down(): void
    {
        // Menghapus kolom jika migration di-rollback
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['no_hp', 'role']);
        });
    }
};