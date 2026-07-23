@extends('layouts.wali')

@section('content')
    {{-- Page Header --}}
    <div class="flex flex-col gap-2">
        <h2 class="text-display-lg font-headline text-on-surface">Dashboard Wali Kelas</h2>
        <p class="text-on-surface-variant text-body-lg font-body">Selamat datang di panel wali kelas.</p>
    </div>

    {{-- Info Card --}}
    <div class="bg-surface rounded-xl border border-outline-variant p-gutter shadow-[0_4px_12px_rgba(0,0,0,0.02)] flex items-start gap-4">
        <div class="w-12 h-12 bg-tertiary-container rounded-lg flex items-center justify-center flex-shrink-0">
            <span class="material-symbols-outlined fill text-on-tertiary text-2xl">school</span>
        </div>
        <div>
            <h3 class="text-headline-md font-headline text-on-surface">Kelas {{ $kelas->nama_kelas }}</h3>
            <p class="text-on-surface-variant text-body-md font-body mt-1">Anda adalah wali kelas ini. Gunakan menu di sidebar untuk melihat data murid, jadwal, dan rekap absensi kelas Anda.</p>
        </div>
    </div>

    {{-- Quick Links --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-component-gap">
        <a href="{{ route('wali.murid') }}" class="bg-surface rounded-xl border border-outline-variant p-6 shadow-[0_4px_12px_rgba(0,0,0,0.02)] hover:shadow-[0_4px_12px_rgba(0,0,0,0.06)] transition-all group">
            <div class="flex items-center gap-3 mb-3">
                <span class="material-symbols-outlined text-primary text-2xl group-hover:scale-110 transition-transform">group</span>
                <h4 class="text-headline-md font-headline text-on-surface">Murid</h4>
            </div>
            <p class="text-on-surface-variant text-body-md font-body">Lihat dan kelola data murid kelas Anda</p>
        </a>

        <a href="{{ route('wali.jadwal') }}" class="bg-surface rounded-xl border border-outline-variant p-6 shadow-[0_4px_12px_rgba(0,0,0,0.02)] hover:shadow-[0_4px_12px_rgba(0,0,0,0.06)] transition-all group">
            <div class="flex items-center gap-3 mb-3">
                <span class="material-symbols-outlined text-tertiary text-2xl group-hover:scale-110 transition-transform">calendar_month</span>
                <h4 class="text-headline-md font-headline text-on-surface">Jadwal</h4>
            </div>
            <p class="text-on-surface-variant text-body-md font-body">Lihat jadwal pelajaran kelas Anda</p>
        </a>

        <a href="{{ route('wali.rekap') }}" class="bg-surface rounded-xl border border-outline-variant p-6 shadow-[0_4px_12px_rgba(0,0,0,0.02)] hover:shadow-[0_4px_12px_rgba(0,0,0,0.06)] transition-all group">
            <div class="flex items-center gap-3 mb-3">
                <span class="material-symbols-outlined text-secondary text-2xl group-hover:scale-110 transition-transform">assignment</span>
                <h4 class="text-headline-md font-headline text-on-surface">Rekap</h4>
            </div>
            <p class="text-on-surface-variant text-body-md font-body">Lihat rekap absensi murid kelas Anda</p>
        </a>
    </div>
@endsection