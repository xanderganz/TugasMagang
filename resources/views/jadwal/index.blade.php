@extends('layouts.app')

@section('content')
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-display-lg font-headline text-on-surface">Manajemen Jadwal</h2>
            <p class="text-on-surface-variant text-body-lg font-body mt-1">Atur jadwal pelajaran per kelas.</p>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="bg-surface rounded-xl border border-outline-variant p-gutter shadow-[0_4px_12px_rgba(0,0,0,0.02)] transition-shadow hover:shadow-[0_4px_12px_rgba(0,0,0,0.05)]">
        <h3 class="text-headline-lg font-headline text-on-surface mb-6 border-b border-outline-variant pb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-primary">{{ $editJadwal ? 'edit_calendar' : 'calendar_add_on' }}</span>
            {{ $editJadwal ? 'Edit Jadwal' : 'Tambah Jadwal Baru' }}
        </h3>

        <form method="POST" action="{{ $editJadwal ? route('jadwal.update', $editJadwal) : route('jadwal.store') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-component-gap">
            @csrf
            @if ($editJadwal) @method('PUT') @endif

            {{-- Kelas --}}
            <div class="flex flex-col gap-2">
                <label class="text-label-md font-label text-on-surface-variant uppercase" for="kelas_id">Kelas</label>
                <div class="relative">
                    <select class="w-full px-4 py-2.5 bg-surface border border-outline-variant rounded text-body-md font-body appearance-none input-focus-ring transition-all outline-none pr-10"
                        id="kelas_id" name="kelas_id" required>
                        <option value="">- Pilih -</option>
                        @foreach ($kelasList as $kelas)
                            <option value="{{ $kelas->id }}"
                                {{ old('kelas_id', $editJadwal->kelas_id ?? '') == $kelas->id ? 'selected' : '' }}>
                                {{ $kelas->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                    <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none">expand_more</span>
                </div>
            </div>

            {{-- Mapel --}}
            <div class="flex flex-col gap-2">
                <label class="text-label-md font-label text-on-surface-variant uppercase" for="mapel_id">Mata Pelajaran / Istirahat</label>
                <div class="relative">
                    <select class="w-full px-4 py-2.5 bg-surface border border-outline-variant rounded text-body-md font-body appearance-none input-focus-ring transition-all outline-none pr-10"
                        id="mapel_id" name="mapel_id" required>
                        <option value="">- Pilih -</option>
                        @php
                            $istirahat = $mapelList->firstWhere(function ($m) {
                                return strtolower($m->nama_mapel) === 'istirahat';
                            });
                            $otherMapel = $mapelList->filter(function ($m) {
                                return strtolower($m->nama_mapel) !== 'istirahat';
                            });
                        @endphp
                        
                        @if($istirahat)
                            <option value="{{ $istirahat->id }}"
                                {{ old('mapel_id', $editJadwal->mapel_id ?? '') == $istirahat->id ? 'selected' : '' }}>
                                {{ $istirahat->nama_mapel }}
                            </option>
                        @endif

                        @foreach ($otherMapel as $mapel)
                            <option value="{{ $mapel->id }}"
                                {{ old('mapel_id', $editJadwal->mapel_id ?? '') == $mapel->id ? 'selected' : '' }}>
                                {{ $mapel->nama_mapel }}
                            </option>
                        @endforeach
                    </select>
                    <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none">expand_more</span>
                </div>
            </div>

            {{-- Guru --}}
            <div class="flex flex-col gap-2">
                <label class="text-label-md font-label text-on-surface-variant uppercase" for="guru_id">Guru Pengajar</label>
                <div class="relative">
                    <select class="w-full px-4 py-2.5 bg-surface border border-outline-variant rounded text-body-md font-body appearance-none input-focus-ring transition-all outline-none pr-10"
                        id="guru_id" name="guru_id" required>
                        <option value="">- Pilih -</option>
                        @foreach ($guruList as $guru)
                            <option value="{{ $guru->id }}"
                                {{ old('guru_id', $editJadwal->guru_id ?? '') == $guru->id ? 'selected' : '' }}>
                                {{ $guru->nama }}
                            </option>
                        @endforeach
                    </select>
                    <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none">expand_more</span>
                </div>
            </div>

            {{-- Hari --}}
            <div class="flex flex-col gap-2">
                <label class="text-label-md font-label text-on-surface-variant uppercase" for="hari">Hari</label>
                <div class="relative">
                    <select class="w-full px-4 py-2.5 bg-surface border border-outline-variant rounded text-body-md font-body appearance-none input-focus-ring transition-all outline-none pr-10"
                        id="hari" name="hari" required>
                        <option value="">- Pilih -</option>
                        @foreach ($hariList as $hari)
                            <option value="{{ $hari }}"
                                {{ old('hari', $editJadwal->hari ?? '') == $hari ? 'selected' : '' }}>
                                {{ ucfirst($hari) }}
                            </option>
                        @endforeach
                    </select>
                    <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none">expand_more</span>
                </div>
            </div>

            {{-- Jam Mulai --}}
            <div class="flex flex-col gap-2">
                <label class="text-label-md font-label text-on-surface-variant uppercase" for="jam_mulai">Jam Mulai</label>
                <input class="px-4 py-2.5 bg-surface border border-outline-variant rounded text-body-md font-body input-focus-ring transition-all outline-none"
                    id="jam_mulai" name="jam_mulai" type="time" value="{{ old('jam_mulai', $editJadwal->jam_mulai ?? '') }}" required>
            </div>

            {{-- Jam Selesai --}}
            <div class="flex flex-col gap-2">
                <label class="text-label-md font-label text-on-surface-variant uppercase" for="jam_selesai">Jam Selesai</label>
                <input class="px-4 py-2.5 bg-surface border border-outline-variant rounded text-body-md font-body input-focus-ring transition-all outline-none"
                    id="jam_selesai" name="jam_selesai" type="time" value="{{ old('jam_selesai', $editJadwal->jam_selesai ?? '') }}" required>
            </div>

            {{-- Action Buttons --}}
            <div class="md:col-span-2 lg:col-span-3 flex justify-end gap-3 mt-4 pt-4 border-t border-outline-variant/50">
                @if ($editJadwal)
                    <a href="{{ route('jadwal.index') }}" class="px-6 py-2.5 text-on-surface-variant hover:bg-background border border-transparent hover:border-outline-variant rounded text-body-md font-body transition-all">Batal</a>
                @endif
                <button type="submit" class="bg-primary-container hover:bg-primary text-on-primary px-6 py-2.5 rounded text-body-md font-body font-medium transition-colors shadow-sm flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">{{ $editJadwal ? 'save' : 'add' }}</span>
                    {{ $editJadwal ? 'Update' : 'Simpan' }}
                </button>
            </div>
        </form>
    </div>

    {{-- Data Table Card --}}
    <div class="bg-surface rounded-xl border border-outline-variant flex flex-col shadow-[0_4px_12px_rgba(0,0,0,0.02)] overflow-hidden">
        <div class="overflow-x-auto w-full">
            <table class="w-full text-left border-collapse">
                <thead class="bg-surface-container-high text-label-md font-label text-on-surface-variant border-b border-outline-variant uppercase">
                    <tr>
                        <th class="py-3 px-6">Hari</th>
                        <th class="py-3 px-6">Jam</th>
                        <th class="py-3 px-6">Kelas</th>
                        <th class="py-3 px-6">Mapel / Istirahat</th>
                        <th class="py-3 px-6">Guru</th>
                        <th class="py-3 px-6 w-32 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-body-md font-body text-on-surface divide-y divide-outline-variant">
                    @forelse ($jadwalList as $jadwal)
                        <tr class="hover:bg-primary/5 transition-colors group">
                            <td class="py-3 px-6 font-medium">{{ ucfirst($jadwal->hari) }}</td>
                            <td class="py-3 px-6 text-on-surface-variant">
                                <span class="bg-surface-container-high px-2 py-1 rounded text-xs font-medium">{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</span>
                            </td>
                            <td class="py-3 px-6">{{ $jadwal->kelas->nama_kelas ?? '-' }}</td>
                            <td class="py-3 px-6">{{ $jadwal->mapel->nama_mapel ?? '-' }}</td>
                            <td class="py-3 px-6">{{ $jadwal->guru->nama ?? '-' }}</td>
                            <td class="py-3 px-6">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('jadwal.index', ['edit' => $jadwal->id]) }}" class="text-secondary hover:text-secondary-container p-1 rounded hover:bg-secondary/10 transition-colors" title="Edit">
                                        <span class="material-symbols-outlined text-[20px]">edit</span>
                                    </a>
                                    <form class="inline" method="POST" action="{{ route('jadwal.destroy', $jadwal) }}"
                                        onsubmit="confirmDelete(event, this, 'Yakin hapus jadwal ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-error hover:text-error-container p-1 rounded hover:bg-error/10 transition-colors" title="Hapus">
                                            <span class="material-symbols-outlined text-[20px]">delete</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-on-surface-variant">Belum ada data jadwal.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection