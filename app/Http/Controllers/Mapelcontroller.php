<?php

namespace App\Http\Controllers;

use App\Models\Mapel;
use Illuminate\Http\Request;

class MapelController extends Controller
{
    public function index(Request $request)
    {
        $mapelList = Mapel::orderBy('nama_mapel')->get();
        $editMapel = $request->has('edit') ? Mapel::find($request->edit) : null;

        return view('mapel.index', compact('mapelList', 'editMapel'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_mapel' => 'required|string|max:255',
        ]);

        Mapel::create($request->only('nama_mapel'));

        return redirect()->route('mapel.index')->with('sukses', 'Mapel berhasil ditambahkan.');
    }

    public function update(Request $request, Mapel $mapel)
    {
        $request->validate([
            'nama_mapel' => 'required|string|max:255',
        ]);

        $mapel->update($request->only('nama_mapel'));

        return redirect()->route('mapel.index')->with('sukses', 'Mapel berhasil diupdate.');
    }

    public function destroy(Mapel $mapel)
    {
        $mapel->delete();

        return redirect()->route('mapel.index')->with('sukses', 'Mapel berhasil dihapus.');
    }
}