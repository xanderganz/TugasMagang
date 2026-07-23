<?php

namespace App\Services;

use App\Models\Sekolah;
use Carbon\Carbon;

class AbsensiService
{
    // Hitung jarak 2 titik koordinat pake formula Haversine, hasil dalam meter
    public function jarakMeter(float $lat1, float $lon1, float $lat2, float $lon2): float
    {
        $radiusBumi = 6371000; // meter

        $deltaLat = deg2rad($lat2 - $lat1);
        $deltaLon = deg2rad($lon2 - $lon1);

        $a = sin($deltaLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($deltaLon / 2) ** 2;

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $radiusBumi * $c;
    }

    // Cek apakah lokasi absen masih dalam radius sekolah
    public function validasiLokasi(float $lat, float $lon): bool
    {
        $sekolah = Sekolah::firstOrFail();

        $jarak = $this->jarakMeter($sekolah->lat, $sekolah->lon, $lat, $lon);

        // Validasi apakah jarak masih dalam radius sekolah
        return $jarak <= $sekolah->radius_meter;
    }

    // Tentukan status "tepat" atau "telat" berdasar jam_masuk sekolah
    public function tentukanStatus(Carbon $waktu): string
    {
        $sekolah = Sekolah::firstOrFail();

        $batasMasuk = Carbon::parse($waktu->toDateString() . ' ' . $sekolah->jam_masuk);

        return $waktu->greaterThan($batasMasuk) ? 'telat' : 'tepat';
    }
}