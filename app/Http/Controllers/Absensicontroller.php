<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Guru;
use App\Services\AbsensiService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AbsensiController extends Controller
{
    public function __construct(protected AbsensiService $absensiService)
    {
    }

    public function store(Request $request)
    {
        $request->validate([
            'foto' => 'required|image|max:5120',
            'lat' => 'required|numeric',
            'lon' => 'required|numeric',
        ]);

        // Tipe user ditentukan dari class model token Sanctum yang login
        $user = $request->user();
        $tipe = $user instanceof Guru ? 'guru' : 'murid';
        $userId = $user->id;

        // Validasi lokasi harus dalam radius sekolah
        $lokasiValid = $this->absensiService->validasiLokasi(
            (float) $request->lat,
            (float) $request->lon
        );

        if (! $lokasiValid) {
            return response()->json([
                'message' => 'Lokasi di luar radius sekolah, absen ditolak.',
            ], 422);
        }

        $waktu = Carbon::now();
        $today = $waktu->toDateString();

        $absensiHariIni = Absensi::where('user_id', $userId)
            ->where('tipe', $tipe)
            ->whereDate('waktu', $today)
            ->first();

        if ($absensiHariIni) {
            // Sudah absen masuk
            if ($absensiHariIni->waktu_pulang) {
                return response()->json([
                    'message' => 'Anda sudah melakukan absen masuk dan pulang hari ini.',
                ], 422);
            }

            // Cek apakah sudah jam 15:00
            if ($waktu->hour < 15) {
                return response()->json([
                    'message' => 'Absen pulang hanya dapat dilakukan setelah jam 15:00.',
                ], 422);
            }

            $fotoPath = $request->file('foto')->store('absensi', 'public');
            $absensiHariIni->update([
                'waktu_pulang' => $waktu,
                'foto_pulang_url' => $fotoPath,
            ]);

            return response()->json([
                'message' => 'Absen pulang berhasil dicatat.',
                'data' => $absensiHariIni,
            ], 200);
        }

        // Belum absen masuk, proses sebagai absen masuk
        $status = $this->absensiService->tentukanStatus($waktu);

        $fotoPath = $request->file('foto')->store('absensi', 'public');

        $absensi = Absensi::create([
            'user_id' => $userId,
            'tipe' => $tipe,
            'foto_url' => $fotoPath,
            'lat' => $request->lat,
            'lon' => $request->lon,
            'waktu' => $waktu,
            'status' => $status,
        ]);

        return response()->json([
            'message' => 'Absensi masuk berhasil dicatat.',
            'data' => $absensi,
        ], 201);
    }

    public function statusHariIni(Request $request)
    {
        $user = $request->user();
        $tipe = $user instanceof Guru ? 'guru' : 'murid';
        $today = Carbon::now()->toDateString();

        $absensi = Absensi::where('user_id', $user->id)
            ->where('tipe', $tipe)
            ->whereDate('waktu', $today)
            ->first();

        return response()->json([
            'sudah_masuk' => $absensi ? true : false,
            'sudah_pulang' => ($absensi && $absensi->waktu_pulang) ? true : false,
            'waktu_masuk' => $absensi ? Carbon::parse($absensi->waktu)->format('H:i') : null,
            'waktu_pulang' => ($absensi && $absensi->waktu_pulang) ? Carbon::parse($absensi->waktu_pulang)->format('H:i') : null,
        ]);
    }

    // Riwayat absensi milik user yang login
    public function riwayat(Request $request)
    {
        $user = $request->user();
        $tipe = $user instanceof Guru ? 'guru' : 'murid';

        $riwayat = Absensi::where('user_id', $user->id)
            ->where('tipe', $tipe)
            ->orderByDesc('waktu')
            ->get();

        return response()->json($riwayat);
    }
}