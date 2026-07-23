<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Murid;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class WaliKelasController extends Controller
{
    // Ambil kelas yang diampu guru login (asumsi 1 guru = wali 1 kelas)
    protected function kelasSaya()
    {
        return Auth::guard('guru')->user()->kelasWali()->first();
    }

    public function dashboard()
    {
        $kelas = $this->kelasSaya();

        return view('wali.dashboard', compact('kelas'));
    }

    public function murid()
    {
        $kelas = $this->kelasSaya();
        $muridList = Murid::where('kelas_id', $kelas->id)->orderBy('nama')->get();

        return view('wali.murid', compact('kelas', 'muridList'));
    }

    // Wali kelas cuma boleh reset password murid di kelasnya sendiri
    public function resetPasswordMurid(Request $request, Murid $murid)
    {
        $kelas = $this->kelasSaya();

        if ($murid->kelas_id !== $kelas->id) {
            abort(403, 'Murid ini bukan bagian dari kelas anda.');
        }

        $request->validate(['password' => 'required|min:6']);

        $murid->update(['password' => Hash::make($request->password)]);

        return back()->with('sukses', 'Password ' . $murid->nama . ' berhasil direset.');
    }

    public function jadwal()
    {
        $kelas = $this->kelasSaya();
        $jadwalList = $kelas->jadwal()->with(['mapel', 'guru'])
            ->orderBy('hari')->orderBy('jam_mulai')->get();

        return view('wali.jadwal', compact('kelas', 'jadwalList'));
    }

    public function rekapAbsensi()
    {
        $kelas = $this->kelasSaya();
        $muridIds = Murid::where('kelas_id', $kelas->id)->pluck('id');

        $absensiList = Absensi::where('tipe', 'murid')
            ->whereIn('user_id', $muridIds)
            ->orderByDesc('waktu')
            ->get();

        // Petakan nama murid manual (Absensi gak ada relasi FK langsung)
        $namaMurid = Murid::whereIn('id', $muridIds)->pluck('nama', 'id');

        return view('wali.rekap', compact('kelas', 'absensiList', 'namaMurid'));
    }
}