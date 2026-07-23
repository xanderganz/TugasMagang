@extends('layouts.app')

@section('content')
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-display-lg font-headline text-on-surface">Manajemen Mata Pelajaran</h2>
            <p class="text-on-surface-variant text-body-lg font-body mt-1">Kelola daftar mata pelajaran sekolah.</p>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="bg-surface rounded-xl border border-outline-variant p-gutter shadow-[0_4px_12px_rgba(0,0,0,0.02)] transition-shadow hover:shadow-[0_4px_12px_rgba(0,0,0,0.05)]">
        <h3 class="text-headline-lg font-headline text-on-surface mb-6 border-b border-outline-variant pb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-primary">{{ $editMapel ? 'edit' : 'library_add' }}</span>
            {{ $editMapel ? 'Edit Mata Pelajaran' : 'Tambah Mata Pelajaran' }}
        </h3>

        <form method="POST" action="{{ $editMapel ? route('mapel.update', $editMapel) : route('mapel.store') }}" class="flex flex-col sm:flex-row gap-component-gap items-end">
            @csrf
            @if ($editMapel) @method('PUT') @endif

            <div class="flex flex-col gap-2 flex-1 w-full">
                <label class="text-label-md font-label text-on-surface-variant uppercase" for="nama_mapel">Nama Mata Pelajaran</label>
                <input class="px-4 py-2.5 bg-surface border border-outline-variant rounded text-body-md font-body input-focus-ring transition-all outline-none"
                    id="nama_mapel" name="nama_mapel" type="text" value="{{ old('nama_mapel', $editMapel->nama_mapel ?? '') }}" required placeholder="Contoh: Matematika">
            </div>

            <div class="flex gap-3">
                @if ($editMapel)
                    <a href="{{ route('mapel.index') }}" class="px-6 py-2.5 text-on-surface-variant hover:bg-background border border-transparent hover:border-outline-variant rounded text-body-md font-body transition-all whitespace-nowrap">Batal</a>
                @endif
                <button type="submit" class="bg-primary-container hover:bg-primary text-on-primary px-6 py-2.5 rounded text-body-md font-body font-medium transition-colors shadow-sm flex items-center gap-2 whitespace-nowrap">
                    <span class="material-symbols-outlined text-sm">{{ $editMapel ? 'save' : 'add' }}</span>
                    {{ $editMapel ? 'Update' : 'Simpan' }}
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
                        <th class="py-3 px-6">Nama Mata Pelajaran</th>
                        <th class="py-3 px-6 w-32 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-body-md font-body text-on-surface divide-y divide-outline-variant">
                    @forelse ($mapelList as $mapel)
                        <tr class="hover:bg-primary/5 transition-colors group">
                            <td class="py-3 px-6 font-medium">{{ $mapel->nama_mapel }}</td>
                            <td class="py-3 px-6">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('mapel.index', ['edit' => $mapel->id]) }}" class="text-secondary hover:text-secondary-container p-1 rounded hover:bg-secondary/10 transition-colors" title="Edit">
                                        <span class="material-symbols-outlined text-[20px]">edit</span>
                                    </a>
                                    <form class="inline" method="POST" action="{{ route('mapel.destroy', $mapel) }}"
                                        onsubmit="confirmDelete(event, this, 'Yakin hapus {{ $mapel->nama_mapel }}?')">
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
                            <td colspan="2" class="py-8 text-center text-on-surface-variant">Belum ada data mata pelajaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection