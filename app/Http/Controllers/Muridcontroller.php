<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Murid;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MuridController extends Controller
{
    public function index(Request $request)
    {
        $muridList = Murid::with('kelas')->orderBy('nama')->get();
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        $editMurid = $request->has('edit') ? Murid::find($request->edit) : null;

        return view('murid.index', compact('muridList', 'kelasList', 'editMurid'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nis' => 'required|string|unique:murid,nis',
            'email' => 'nullable|email',
            'password' => 'required|min:6',
            'kelas_id' => 'nullable|exists:kelas,id',
        ]);

        Murid::create([
            'nama' => $request->nama,
            'nis' => $request->nis,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'kelas_id' => $request->kelas_id,
        ]);

        return redirect()->route('murid.index')->with('sukses', 'Murid berhasil ditambahkan.');
    }

    public function update(Request $request, Murid $murid)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nis' => 'required|string|unique:murid,nis,' . $murid->id,
            'email' => 'nullable|email',
            'password' => 'nullable|min:6',
            'kelas_id' => 'nullable|exists:kelas,id',
        ]);

        $murid->nama = $request->nama;
        $murid->nis = $request->nis;
        $murid->email = $request->email;
        $murid->kelas_id = $request->kelas_id;

        if ($request->filled('password')) {
            $murid->password = Hash::make($request->password);
        }

        $murid->save();

        return redirect()->route('murid.index')->with('sukses', 'Murid berhasil diupdate.');
    }

    public function destroy(Murid $murid)
    {
        $murid->delete();

        return redirect()->route('murid.index')->with('sukses', 'Murid berhasil dihapus.');
    }
}