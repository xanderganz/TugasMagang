@extends('layouts.app')

@section('content')
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-display-lg font-headline text-on-surface">Manajemen Guru</h2>
            <p class="text-on-surface-variant text-body-lg font-body mt-1">Tambah, edit, dan kelola data guru.</p>
        </div>
    </div>

    {{-- Form Card --}}
    <div class="bg-surface rounded-xl border border-outline-variant p-gutter shadow-[0_4px_12px_rgba(0,0,0,0.02)] transition-shadow hover:shadow-[0_4px_12px_rgba(0,0,0,0.05)]">
        <h3 class="text-headline-lg font-headline text-on-surface mb-6 border-b border-outline-variant pb-4 flex items-center gap-2">
            <span class="material-symbols-outlined text-primary">{{ $editGuru ? 'edit' : 'person_add' }}</span>
            {{ $editGuru ? 'Edit Data Guru' : 'Tambah Guru Baru' }}
        </h3>

        <form method="POST" action="{{ $editGuru ? route('guru.update', $editGuru) : route('guru.store') }}" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-component-gap">
            @csrf
            @if ($editGuru) @method('PUT') @endif

            {{-- Nama --}}
            <div class="flex flex-col gap-2">
                <label class="text-label-md font-label text-on-surface-variant uppercase" for="nama">Nama Lengkap</label>
                <input class="px-4 py-2.5 bg-surface border border-outline-variant rounded text-body-md font-body input-focus-ring transition-all outline-none"
                    id="nama" name="nama" type="text" value="{{ old('nama', $editGuru->nama ?? '') }}" required placeholder="Masukkan nama guru">
            </div>

            {{-- NIP --}}
            <div class="flex flex-col gap-2">
                <label class="text-label-md font-label text-on-surface-variant uppercase" for="nip">NIP</label>
                <input class="px-4 py-2.5 bg-surface border border-outline-variant rounded text-body-md font-body input-focus-ring transition-all outline-none"
                    id="nip" name="nip" type="text" value="{{ old('nip', $editGuru->nip ?? '') }}" required placeholder="Nomor Induk Pegawai">
            </div>

            {{-- Email --}}
            <div class="flex flex-col gap-2">
                <label class="text-label-md font-label text-on-surface-variant uppercase" for="email">Email</label>
                <input class="px-4 py-2.5 bg-surface border border-outline-variant rounded text-body-md font-body input-focus-ring transition-all outline-none"
                    id="email" name="email" type="email" value="{{ old('email', $editGuru->email ?? '') }}" required placeholder="guru@sekolah.edu">
            </div>

            {{-- Password --}}
            <div class="flex flex-col gap-2">
                <label class="text-label-md font-label text-on-surface-variant uppercase" for="password">Password {{ $editGuru ? '(kosongkan jika tidak diubah)' : '' }}</label>
                <div class="relative">
                    <input class="w-full px-4 py-2.5 pr-10 bg-surface border border-outline-variant rounded text-body-md font-body input-focus-ring transition-all outline-none"
                        id="password" name="password" type="password" {{ $editGuru ? '' : 'required' }} placeholder="••••••••">
                    <button type="button" onclick="togglePw(this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant hover:text-primary transition-colors focus:outline-none">
                        <span class="material-symbols-outlined text-[20px]">visibility_off</span>
                    </button>
                </div>
            </div>

            {{-- Superadmin Checkbox --}}
            <div class="flex flex-col gap-2 justify-end">
                <label class="flex items-center gap-3 cursor-pointer px-4 py-2.5 bg-surface border border-outline-variant rounded hover:bg-surface-container-low transition-colors">
                    <input type="checkbox" name="is_admin" value="1"
                        class="rounded border-outline-variant text-primary focus:ring-primary h-5 w-5"
                        {{ old('is_admin', $editGuru->is_admin ?? false) ? 'checked' : '' }}>
                    <span class="text-body-md font-body text-on-surface">Superadmin</span>
                </label>
            </div>

            {{-- Action Buttons --}}
            <div class="md:col-span-2 lg:col-span-3 flex justify-end gap-3 mt-4 pt-4 border-t border-outline-variant/50">
                @if ($editGuru)
                    <a href="{{ route('guru.index') }}" class="px-6 py-2.5 text-on-surface-variant hover:bg-background border border-transparent hover:border-outline-variant rounded text-body-md font-body transition-all">Batal</a>
                @endif
                <button type="submit" class="bg-primary-container hover:bg-primary text-on-primary px-6 py-2.5 rounded text-body-md font-body font-medium transition-colors shadow-sm flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">{{ $editGuru ? 'save' : 'add' }}</span>
                    {{ $editGuru ? 'Update' : 'Simpan' }}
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
                        <th class="py-3 px-6">Nama</th>
                        <th class="py-3 px-6">NIP</th>
                        <th class="py-3 px-6">Email</th>
                        <th class="py-3 px-6 w-32">Superadmin</th>
                        <th class="py-3 px-6 w-32 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-body-md font-body text-on-surface divide-y divide-outline-variant">
                    @forelse ($guruList as $guru)
                        <tr class="hover:bg-primary/5 transition-colors group">
                            <td class="py-3 px-6 font-medium">{{ $guru->nama }}</td>
                            <td class="py-3 px-6 text-on-surface-variant">{{ $guru->nip ?? '-' }}</td>
                            <td class="py-3 px-6 text-on-surface-variant">{{ $guru->email }}</td>
                            <td class="py-3 px-6">
                                @if ($guru->is_admin)
                                    <span class="inline-flex items-center gap-1.5 text-on-secondary-container text-xs font-medium bg-secondary-container/30 px-2.5 py-1 rounded-full">
                                        <span class="w-1.5 h-1.5 rounded-full bg-secondary-container"></span>Ya
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 text-on-surface-variant text-xs font-medium bg-surface-container-high px-2.5 py-1 rounded-full">
                                        <span class="w-1.5 h-1.5 rounded-full bg-on-surface-variant"></span>Tidak
                                    </span>
                                @endif
                            </td>
                            <td class="py-3 px-6">
                                <div class="flex items-center justify-center gap-2">
                                    <a href="{{ route('guru.index', ['edit' => $guru->id]) }}" class="text-secondary hover:text-secondary-container p-1 rounded hover:bg-secondary/10 transition-colors" title="Edit">
                                        <span class="material-symbols-outlined text-[20px]">edit</span>
                                    </a>
                                    <form class="inline" method="POST" action="{{ route('guru.destroy', $guru) }}"
                                        onsubmit="confirmDelete(event, this, 'Yakin hapus {{ $guru->nama }}?')">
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
                            <td colspan="5" class="py-8 text-center text-on-surface-variant">Belum ada data guru.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection