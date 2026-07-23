<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class GuruController extends Controller
{
    public function index(Request $request)
    {
        $guruList = Guru::orderBy('nama')->get();
        $editGuru = $request->has('edit') ? Guru::find($request->edit) : null;

        return view('guru.index', compact('guruList', 'editGuru'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'required|string|unique:guru,nip',
            'email' => 'required|email|unique:guru,email',
            'password' => 'required|min:6',
            'is_admin' => 'nullable|boolean',
        ]);

        Guru::create([
            'nama' => $request->nama,
            'nip' => $request->nip,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'is_admin' => $request->boolean('is_admin'),
        ]);

        return redirect()->route('guru.index')->with('sukses', 'Guru berhasil ditambahkan.');
    }

    public function update(Request $request, Guru $guru)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'required|string|unique:guru,nip,' . $guru->id,
            'email' => 'required|email|unique:guru,email,' . $guru->id,
            'password' => 'nullable|min:6',
            'is_admin' => 'nullable|boolean',
        ]);

        $guru->nama = $request->nama;
        $guru->nip = $request->nip;
        $guru->email = $request->email;
        $guru->is_admin = $request->boolean('is_admin');

        if ($request->filled('password')) {
            $guru->password = Hash::make($request->password);
        }

        $guru->save();

        return redirect()->route('guru.index')->with('sukses', 'Guru berhasil diupdate.');
    }

    public function destroy(Guru $guru)
    {
        $guru->delete();

        return redirect()->route('guru.index')->with('sukses', 'Guru berhasil dihapus.');
    }
}