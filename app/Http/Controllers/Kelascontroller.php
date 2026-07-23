<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Kelas;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index(Request $request)
    {
        $kelasList = Kelas::with('waliKelas')->orderBy('nama_kelas')->get();
        $guruList = Guru::orderBy('nama')->get();
        $editKelas = $request->has('edit') ? Kelas::find($request->edit) : null;

        return view('kelas.index', compact('kelasList', 'guruList', 'editKelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required|string|max:255',
            'wali_kelas_id' => 'nullable|exists:guru,id',
        ]);

        Kelas::create($request->only('nama_kelas', 'wali_kelas_id'));

        return redirect()->route('kelas.index')->with('sukses', 'Kelas berhasil ditambahkan.');
    }

    public function update(Request $request, Kelas $kelas)
    {
        $request->validate([
            'nama_kelas' => 'required|string|max:255',
            'wali_kelas_id' => 'nullable|exists:guru,id',
        ]);

        $kelas->update($request->only('nama_kelas', 'wali_kelas_id'));

        return redirect()->route('kelas.index')->with('sukses', 'Kelas berhasil diupdate.');
    }

    public function destroy(Kelas $kelas)
    {
        $kelas->delete();

        return redirect()->route('kelas.index')->with('sukses', 'Kelas berhasil dihapus.');
    }
}