<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tambah kolom NIP ke tabel guru (untuk login mobile)
        Schema::table('guru', function (Blueprint $table) {
            $table->string('nip')->nullable()->unique()->after('nama');
        });

        // Tambah kolom NISN dan email ke tabel murid
        Schema::table('murid', function (Blueprint $table) {
            $table->string('nisn')->nullable()->unique()->after('nis');
            $table->string('email')->nullable()->after('nisn');
        });
    }

    public function down(): void
    {
        Schema::table('guru', function (Blueprint $table) {
            $table->dropColumn('nip');
        });

        Schema::table('murid', function (Blueprint $table) {
            $table->dropColumn(['nisn', 'email']);
        });
    }
};
