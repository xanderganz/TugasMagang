<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Jadwal;
use App\Models\Kelas;
use App\Models\Mapel;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    protected array $hariList = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu'];

    public function index(Request $request)
    {
        $jadwalList = Jadwal::with(['kelas', 'mapel', 'guru'])
            ->orderBy('hari')->orderBy('jam_mulai')->get();
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        $mapelList = Mapel::orderBy('nama_mapel')->get();
        $guruList = Guru::orderBy('nama')->get();
        $editJadwal = $request->has('edit') ? Jadwal::find($request->edit) : null;
        $hariList = $this->hariList;

        return view('jadwal.index', compact(
            'jadwalList', 'kelasList', 'mapelList', 'guruList', 'editJadwal', 'hariList'
        ));
    }

    protected function rules(): array
    {
        return [
            'kelas_id' => 'required|exists:kelas,id',
            'mapel_id' => 'required|exists:mapel,id',
            'guru_id' => 'required|exists:guru,id',
            'hari' => 'required|in:' . implode(',', $this->hariList),
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
        ];
    }

    public function store(Request $request)
    {
        $request->validate($this->rules());

        Jadwal::create($request->only(
            'kelas_id', 'mapel_id', 'guru_id', 'hari', 'jam_mulai', 'jam_selesai'
        ));

        return redirect()->route('jadwal.index')->with('sukses', 'Jadwal berhasil ditambahkan.');
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        $request->validate($this->rules());

        $jadwal->update($request->only(
            'kelas_id', 'mapel_id', 'guru_id', 'hari', 'jam_mulai', 'jam_selesai'
        ));

        return redirect()->route('jadwal.index')->with('sukses', 'Jadwal berhasil diupdate.');
    }

    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();

        return redirect()->route('jadwal.index')->with('sukses', 'Jadwal berhasil dihapus.');
    }
}