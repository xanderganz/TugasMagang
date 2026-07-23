@extends('layouts.app')

@section('content')
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-display-lg font-headline text-on-surface">Manajemen Kelas</h2>
            <p class="text-on-surface-variant text-body-lg font-body mt-1">Kelola data kelas dan wali kelas.</p>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="bg-surface rounded-xl border border-outline-variant p-gutter shadow-[0_4px_12px_rgba(0,0,0,0.02)] transition-shadow hover:shadow-[0_4px_12px_rgba(0,0,0,0.05)]">
        <h3 class="text-headline-lg font-headline text-on-surface mb-6 border-b border-outline-variant pb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-primary">{{ $editKelas ? 'edit' : 'add_home' }}</span>
            {{ $editKelas ? 'Edit Kelas' : 'Tambah Kelas Baru' }}
        </h3>

        <form method="POST" action="{{ $editKelas ? route('kelas.update', $editKelas) : route('kelas.store') }}" class="grid grid-cols-1 md:grid-cols-2 gap-component-gap">
            @csrf
            @if ($editKelas) @method('PUT') @endif

            {{-- Nama Kelas --}}
            <div class="flex flex-col gap-2">
                <label class="text-label-md font-label text-on-surface-variant uppercase" for="nama_kelas">Nama Kelas</label>
                <input class="px-4 py-2.5 bg-surface border border-outline-variant rounded text-body-md font-body input-focus-ring transition-all outline-none"
                    id="nama_kelas" name="nama_kelas" type="text" value="{{ old('nama_kelas', $editKelas->nama_kelas ?? '') }}" required placeholder="Contoh: X IPA 1">
            </div>

            {{-- Wali Kelas --}}
            <div class="flex flex-col gap-2">
                <label class="text-label-md font-label text-on-surface-variant uppercase" for="wali_kelas_id">Wali Kelas</label>
                <div class="relative">
                    <select class="w-full px-4 py-2.5 bg-surface border border-outline-variant rounded text-body-md font-body appearance-none input-focus-ring transition-all outline-none pr-10"
                        id="wali_kelas_id" name="wali_kelas_id">
                        <option value="">- Belum ada -</option>
                        @foreach ($guruList as $guru)
                            <option value="{{ $guru->id }}"
                                {{ old('wali_kelas_id', $editKelas->wali_kelas_id ?? '') == $guru->id ? 'selected' : '' }}>
                                {{ $guru->nama }}
                            </option>
                        @endforeach
                    </select>
                    <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none">expand_more</span>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="md:col-span-2 flex justify-end gap-3 mt-4 pt-4 border-t border-outline-variant/50">
                @if ($editKelas)
                    <a href="{{ route('kelas.index') }}" class="px-6 py-2.5 text-on-surface-variant hover:bg-background border border-transparent hover:border-outline-variant rounded text-body-md font-body transition-all">Batal</a>
                @endif
                <button type="submit" class="bg-primary-container hover:bg-primary text-on-primary px-6 py-2.5 rounded text-body-md font-body font-medium transition-colors shadow-sm flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">{{ $editKelas ? 'save' : 'add' }}</span>
                    {{ $editKelas ? 'Update' : 'Simpan' }}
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
                        <th class="py-3 px-6">Nama Kelas</th>
                        <th class="py-3 px-6">Wali Kelas</th>
                        <th class="py-3 px-6 w-32 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-body-md font-body text-on-surface divide-y divide-outline-variant">
                    @forelse ($kelasList as $kelas)
                        <tr class="hover:bg-primary/5 transition-colors group">
                            <td class="py-3 px-6 font-medium">{{ $kelas->nama_kelas }}</td>
                            <td class="py-3 px-6 text-on-surface-variant">{{ $kelas->waliKelas->nama ?? '-' }}</td>
                            <td class="py-3 px-6">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('kelas.index', ['edit' => $kelas->id]) }}" class="text-secondary hover:text-secondary-container p-1 rounded hover:bg-secondary/10 transition-colors" title="Edit">
                                        <span class="material-symbols-outlined text-[20px]">edit</span>
                                    </a>
                                    <form class="inline" method="POST" action="{{ route('kelas.destroy', $kelas) }}"
                                        onsubmit="confirmDelete(event, this, 'Yakin hapus {{ $kelas->nama_kelas }}?')">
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
                            <td colspan="3" class="py-8 text-center text-on-surface-variant">Belum ada data kelas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection