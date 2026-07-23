<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Jadwal;
use Illuminate\Http\Request;

class JadwalApiController extends Controller
{
    // Jadwal guru = jadwal yang dia ajar. Jadwal murid = jadwal kelasnya.
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user instanceof Guru) {
            $jadwal = Jadwal::with(['kelas', 'mapel'])
                ->where('guru_id', $user->id)
                ->orderBy('hari')
                ->orderBy('jam_mulai')
                ->get();
        } else {
            $jadwal = Jadwal::with(['mapel', 'guru'])
                ->where('kelas_id', $user->kelas_id)
                ->orderBy('hari')
                ->orderBy('jam_mulai')
                ->get();
        }

        return response()->json($jadwal);
    }
}