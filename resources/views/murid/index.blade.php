@extends('layouts.app')

@section('content')
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-display-lg font-headline text-on-surface">Manajemen Murid</h2>
            <p class="text-on-surface-variant text-body-lg font-body mt-1">Tambah, edit, dan kelola data siswa aktif.</p>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="bg-surface rounded-xl border border-outline-variant p-gutter shadow-[0_4px_12px_rgba(0,0,0,0.02)] transition-shadow hover:shadow-[0_4px_12px_rgba(0,0,0,0.05)]">
        <h3 class="text-headline-lg font-headline text-on-surface mb-6 border-b border-outline-variant pb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-primary">{{ $editMurid ? 'edit' : 'person_add' }}</span>
            {{ $editMurid ? 'Edit Data Murid' : 'Tambah Murid Baru' }}
        </h3>

        <form method="POST" action="{{ $editMurid ? route('murid.update', $editMurid) : route('murid.store') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-component-gap">
            @csrf
            @if ($editMurid) @method('PUT') @endif

            {{-- NIS --}}
            <div class="flex flex-col gap-2">
                <label class="text-label-md font-label text-on-surface-variant uppercase" for="nis">Nomor Induk Siswa (NIS)</label>
                <input class="px-4 py-2.5 bg-surface border border-outline-variant rounded text-body-md font-body input-focus-ring transition-all outline-none"
                    id="nis" name="nis" type="text" value="{{ old('nis', $editMurid->nis ?? '') }}" required placeholder="Contoh: 10123">
            </div>

            {{-- Nama --}}
            <div class="flex flex-col gap-2 lg:col-span-2">
                <label class="text-label-md font-label text-on-surface-variant uppercase" for="nama">Nama Lengkap</label>
                <input class="px-4 py-2.5 bg-surface border border-outline-variant rounded text-body-md font-body input-focus-ring transition-all outline-none"
                    id="nama" name="nama" type="text" value="{{ old('nama', $editMurid->nama ?? '') }}" required placeholder="Masukkan nama lengkap siswa">
            </div>

            {{-- Email --}}
            <div class="flex flex-col gap-2">
                <label class="text-label-md font-label text-on-surface-variant uppercase" for="email">Email</label>
                <input class="px-4 py-2.5 bg-surface border border-outline-variant rounded text-body-md font-body input-focus-ring transition-all outline-none"
                    id="email" name="email" type="email" value="{{ old('email', $editMurid->email ?? '') }}" placeholder="siswa@email.com">
            </div>

            {{-- Kelas --}}
            <div class="flex flex-col gap-2">
                <label class="text-label-md font-label text-on-surface-variant uppercase" for="kelas_id">Kelas</label>
                <div class="relative">
                    <select class="w-full px-4 py-2.5 bg-surface border border-outline-variant rounded text-body-md font-body appearance-none input-focus-ring transition-all outline-none pr-10"
                        id="kelas_id" name="kelas_id">
                        <option value="">- Belum ada -</option>
                        @foreach ($kelasList as $kelas)
                            <option value="{{ $kelas->id }}"
                                {{ old('kelas_id', $editMurid->kelas_id ?? '') == $kelas->id ? 'selected' : '' }}>
                                {{ $kelas->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                    <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none">expand_more</span>
                </div>
            </div>

            {{-- Password --}}
            <div class="flex flex-col gap-2 md:col-span-2">
                <label class="text-label-md font-label text-on-surface-variant uppercase" for="password">Password {{ $editMurid ? '(kosongkan jika tidak diubah)' : '' }}</label>
                <div class="relative">
                    <input class="w-full px-4 py-2.5 pr-10 bg-surface border border-outline-variant rounded text-body-md font-body input-focus-ring transition-all outline-none"
                        id="password" name="password" type="password" {{ $editMurid ? '' : 'required' }} placeholder="••••••••">
                    <button type="button" onclick="togglePw(this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant hover:text-primary transition-colors focus:outline-none">
                        <span class="material-symbols-outlined text-[20px]">visibility_off</span>
                    </button>
                </div>
                <p class="text-xs text-on-surface-variant mt-1">Minimal 6 karakter.</p>
            </div>

            {{-- Action Buttons --}}
            <div class="md:col-span-2 lg:col-span-4 flex justify-end gap-3 mt-4 pt-4 border-t border-outline-variant/50">
                @if ($editMurid)
                    <a href="{{ route('murid.index') }}" class="px-6 py-2.5 text-on-surface-variant hover:bg-background border border-transparent hover:border-outline-variant rounded text-body-md font-body transition-all">Batal</a>
                @endif
                <button type="submit" class="bg-primary-container hover:bg-primary text-on-primary px-6 py-2.5 rounded text-body-md font-body font-medium transition-colors shadow-sm flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">{{ $editMurid ? 'save' : 'add' }}</span>
                    {{ $editMurid ? 'Update' : 'Simpan Data' }}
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
                        <th class="py-3 px-6 w-24">NIS</th>
                        <th class="py-3 px-6">Nama Murid</th>
                        <th class="py-3 px-6">Email</th>
                        <th class="py-3 px-6 w-32">Kelas</th>
                        <th class="py-3 px-6 w-32 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-body-md font-body text-on-surface divide-y divide-outline-variant">
                    @forelse ($muridList as $murid)
                        <tr class="hover:bg-primary/5 transition-colors group">
                            <td class="py-3 px-6 font-medium text-on-surface-variant">{{ $murid->nis }}</td>
                            <td class="py-3 px-6 font-medium">{{ $murid->nama }}</td>
                            <td class="py-3 px-6 text-on-surface-variant">{{ $murid->email ?? '-' }}</td>
                            <td class="py-3 px-6">
                                <span class="bg-surface-container-high px-2 py-1 rounded text-xs font-medium text-on-surface-variant">{{ $murid->kelas->nama_kelas ?? '-' }}</span>
                            </td>
                            <td class="py-3 px-6">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('murid.index', ['edit' => $murid->id]) }}" class="text-secondary hover:text-secondary-container p-1 rounded hover:bg-secondary/10 transition-colors" title="Edit">
                                        <span class="material-symbols-outlined text-[20px]">edit</span>
                                    </a>
                                    <form class="inline" method="POST" action="{{ route('murid.destroy', $murid) }}"
                                        onsubmit="confirmDelete(event, this, 'Yakin hapus {{ $murid->nama }}?')">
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
                            <td colspan="6" class="py-8 text-center text-on-surface-variant">Belum ada data murid.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection