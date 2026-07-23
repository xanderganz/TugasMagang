<?php

namespace Database\Seeders;

use App\Models\Guru;
use App\Models\Sekolah;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Buat data titik pusat absen sekolah (Geofencing)
        Sekolah::firstOrCreate(
            ['nama' => 'SMK 17 Agustus 1945'],
            [
                'lat' => -7.306825,
                'lon' => 112.7288062,
                'radius_meter' => 50,
                'jam_masuk' => '07:00:00',
            ]
        );

        // 2. Buat akun Admin utama untuk login (di tabel guru, karena guard 'guru')
        Guru::firstOrCreate(
            ['email' => 'admin@sekolah.com'],
            [
                'nama' => 'Admin Utama',
                'password' => Hash::make('password123'),
                'is_admin' => true,
            ]
        );
    }
}