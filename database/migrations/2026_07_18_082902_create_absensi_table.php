<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('absensi', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->enum('tipe', ['guru', 'murid']);
            $table->string('foto_url');
            $table->decimal('lat', 10, 7);
            $table->decimal('lon', 10, 7);
            $table->dateTime('waktu');
            $table->enum('status', ['tepat', 'telat']);
            $table->timestamps();

            $table->index(['user_id', 'tipe']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absensi');
    }
};