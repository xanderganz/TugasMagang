<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use Illuminate\Http\Request;

class RekapAbsensiController extends Controller
{
    public function index(Request $request)
    {
        $query = Absensi::query();

        if ($request->filled('tanggal')) {
            $query->whereDate('waktu', $request->tanggal);
        }

        if ($request->filled('tipe')) {
            $query->where('tipe', $request->tipe);
        }

        $absensiList = $query->orderByDesc('waktu')->get();

        return view('rekap.index', [
            'absensiList' => $absensiList,
            'tanggal' => $request->tanggal,
            'tipe' => $request->tipe,
        ]);
    }
}