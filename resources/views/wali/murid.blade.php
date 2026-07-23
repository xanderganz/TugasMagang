@extends('layouts.wali')

@section('content')
    {{-- Page Header --}}
    <div class="flex flex-col gap-2">
        <h2 class="text-display-lg font-headline text-on-surface">Murid Kelas {{ $kelas->nama_kelas }}</h2>
        <p class="text-on-surface-variant text-body-lg font-body">Daftar murid dan reset password.</p>
    </div>

    {{-- Data Table Card --}}
    <div class="bg-surface rounded-xl border border-outline-variant flex flex-col shadow-[0_4px_12px_rgba(0,0,0,0.02)] overflow-hidden">
        <div class="overflow-x-auto w-full">
            <table class="w-full text-left border-collapse">
                <thead class="bg-surface-container-high text-label-md font-label text-on-surface-variant border-b border-outline-variant uppercase">
                    <tr>
                        <th class="py-3 px-6">Nama</th>
                        <th class="py-3 px-6 w-28">NIS</th>
                        <th class="py-3 px-6">Reset Password</th>
                    </tr>
                </thead>
                <tbody class="text-body-md font-body text-on-surface divide-y divide-outline-variant">
                    @forelse ($muridList as $murid)
                        <tr class="hover:bg-primary/5 transition-colors">
                            <td class="py-3 px-6 font-medium">{{ $murid->nama }}</td>
                            <td class="py-3 px-6 text-on-surface-variant">{{ $murid->nis }}</td>
                            <td class="py-3 px-6">
                                <form method="POST" action="{{ route('wali.murid.resetPassword', $murid) }}" class="flex items-center gap-3">
                                    @csrf
                                    <div class="relative">
                                        <input type="password" name="password" placeholder="Password baru" required minlength="6"
                                            class="px-3 py-2 pr-9 bg-surface border border-outline-variant rounded text-body-md font-body input-focus-ring transition-all outline-none w-48">
                                        <button type="button" onclick="togglePw(this)" class="absolute right-2 top-1/2 -translate-y-1/2 text-on-surface-variant hover:text-primary transition-colors focus:outline-none">
                                            <span class="material-symbols-outlined text-[18px]">visibility_off</span>
                                        </button>
                                    </div>
                                    <button type="submit" class="bg-primary-container hover:bg-primary text-on-primary px-4 py-2 rounded text-body-md font-body font-medium transition-colors shadow-sm flex items-center gap-1.5 whitespace-nowrap">
                                        <span class="material-symbols-outlined text-[16px]">lock_reset</span>
                                        Reset
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-8 text-center text-on-surface-variant">Belum ada data murid.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection