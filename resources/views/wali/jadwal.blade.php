@extends('layouts.wali')

@section('content')
    {{-- Page Header --}}
    <div class="flex flex-col gap-2">
        <h2 class="text-display-lg font-headline text-on-surface">Jadwal Kelas {{ $kelas->nama_kelas }}</h2>
        <p class="text-on-surface-variant text-body-lg font-body">Jadwal pelajaran kelas Anda.</p>
    </div>

    {{-- Data Table Card --}}
    <div class="bg-surface rounded-xl border border-outline-variant flex flex-col shadow-[0_4px_12px_rgba(0,0,0,0.02)] overflow-hidden">
        <div class="overflow-x-auto w-full">
            <table class="w-full text-left border-collapse">
                <thead class="bg-surface-container-high text-label-md font-label text-on-surface-variant border-b border-outline-variant uppercase">
                    <tr>
                        <th class="py-3 px-6">Hari</th>
                        <th class="py-3 px-6">Jam</th>
                        <th class="py-3 px-6">Mapel</th>
                        <th class="py-3 px-6">Guru</th>
                    </tr>
                </thead>
                <tbody class="text-body-md font-body text-on-surface divide-y divide-outline-variant">
                    @forelse ($jadwalList as $jadwal)
                        <tr class="hover:bg-primary/5 transition-colors">
                            <td class="py-3 px-6 font-medium">{{ ucfirst($jadwal->hari) }}</td>
                            <td class="py-3 px-6 text-on-surface-variant">
                                <span class="bg-surface-container-high px-2 py-1 rounded text-xs font-medium">{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</span>
                            </td>
                            <td class="py-3 px-6">{{ $jadwal->mapel->nama_mapel ?? '-' }}</td>
                            <td class="py-3 px-6">{{ $jadwal->guru->nama ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-8 text-center text-on-surface-variant">Belum ada jadwal.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection