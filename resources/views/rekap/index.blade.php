@extends('layouts.app')

@section('content')
    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-display-lg font-headline text-on-surface">Rekap Absensi</h2>
            <p class="text-on-surface-variant text-body-lg font-body mt-1">Lihat riwayat absensi guru dan murid.</p>
        </div>
    </div>

    {{-- Filter Card --}}
    <div class="bg-surface rounded-xl border border-outline-variant p-gutter shadow-[0_4px_12px_rgba(0,0,0,0.02)]">
        <form method="GET" action="{{ route('rekap.index') }}" class="flex flex-col sm:flex-row gap-component-gap items-end flex-wrap">
            {{-- Tanggal --}}
            <div class="flex flex-col gap-2 w-full sm:w-auto">
                <label class="text-label-md font-label text-on-surface-variant uppercase" for="tanggal">Tanggal</label>
                <input class="px-4 py-2.5 bg-surface border border-outline-variant rounded text-body-md font-body input-focus-ring transition-all outline-none"
                    id="tanggal" name="tanggal" type="date" value="{{ $tanggal ?? '' }}">
            </div>

            {{-- Tipe --}}
            <div class="flex flex-col gap-2 w-full sm:w-auto">
                <label class="text-label-md font-label text-on-surface-variant uppercase" for="tipe">Tipe</label>
                <div class="relative">
                    <select class="w-full px-4 py-2.5 bg-surface border border-outline-variant rounded text-body-md font-body appearance-none input-focus-ring transition-all outline-none pr-10 min-w-[160px]"
                        id="tipe" name="tipe">
                        <option value="">-- Semua --</option>
                        <option value="guru" {{ ($tipe ?? '') === 'guru' ? 'selected' : '' }}>Guru</option>
                        <option value="murid" {{ ($tipe ?? '') === 'murid' ? 'selected' : '' }}>Murid</option>
                    </select>
                    <span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none">expand_more</span>
                </div>
            </div>

            {{-- Buttons --}}
            <div class="flex gap-3">
                <button type="submit" class="bg-primary-container hover:bg-primary text-on-primary px-6 py-2.5 rounded text-body-md font-body font-medium transition-colors shadow-sm flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">filter_list</span>
                    Filter
                </button>
                <a href="{{ route('rekap.index') }}" class="border border-outline-variant text-on-surface-variant hover:bg-background px-6 py-2.5 rounded text-body-md font-body transition-colors flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">refresh</span>
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Data Table Card --}}
    @if ($absensiList->isEmpty())
        <div class="bg-surface rounded-xl border border-outline-variant p-12 text-center">
            <span class="material-symbols-outlined text-on-surface-variant text-5xl mb-4 block">event_busy</span>
            <p class="text-on-surface-variant text-body-lg font-body">Belum ada data absensi.</p>
        </div>
    @else
        <div class="bg-surface rounded-xl border border-outline-variant flex flex-col shadow-[0_4px_12px_rgba(0,0,0,0.02)] overflow-hidden">
            <div class="overflow-x-auto w-full">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-surface-container-high text-label-md font-label text-on-surface-variant border-b border-outline-variant uppercase">
                        <tr>
                            <th class="py-3 px-6 w-16">No</th>
                            <th class="py-3 px-6">Tipe</th>
                            <th class="py-3 px-6">Nama User</th>
                            <th class="py-3 px-6">Waktu</th>
                            <th class="py-3 px-6">Status</th>
                            <th class="py-3 px-6">Lat</th>
                            <th class="py-3 px-6">Lon</th>
                            <th class="py-3 px-6 w-24">Foto</th>
                        </tr>
                    </thead>
                    <tbody class="text-body-md font-body text-on-surface divide-y divide-outline-variant">
                        @foreach ($absensiList as $i => $absensi)
                            <tr class="hover:bg-primary/5 transition-colors">
                                <td class="py-3 px-6 text-on-surface-variant">{{ $i + 1 }}</td>
                                <td class="py-3 px-6">
                                    <span class="inline-flex items-center gap-1.5 text-xs font-medium px-2.5 py-1 rounded-full
                                        {{ $absensi->tipe === 'guru' ? 'bg-tertiary-container/20 text-tertiary' : 'bg-secondary-container/30 text-on-secondary-container' }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $absensi->tipe === 'guru' ? 'bg-tertiary' : 'bg-secondary-container' }}"></span>
                                        {{ ucfirst($absensi->tipe) }}
                                    </span>
                                </td>
                                <td class="py-3 px-6 font-medium">{{ $absensi->user() ? $absensi->user()->nama : 'Unknown' }}</td>
                                <td class="py-3 px-6 text-on-surface-variant">{{ $absensi->waktu }}</td>
                                <td class="py-3 px-6">
                                    @php
                                        $statusColors = [
                                            'hadir' => 'bg-success/10 text-success',
                                            'telat' => 'bg-warning/10 text-warning',
                                            'alfa' => 'bg-error/10 text-error',
                                        ];
                                        $colorClass = $statusColors[strtolower($absensi->status)] ?? 'bg-surface-container-high text-on-surface-variant';
                                    @endphp
                                    <span class="inline-flex items-center text-xs font-medium px-2.5 py-1 rounded-full {{ $colorClass }}">
                                        {{ ucfirst($absensi->status) }}
                                    </span>
                                </td>
                                <td class="py-3 px-6 text-on-surface-variant text-label-sm">{{ $absensi->lat }}</td>
                                <td class="py-3 px-6 text-on-surface-variant text-label-sm">{{ $absensi->lon }}</td>
                                <td class="py-3 px-6">
                                    <button type="button" onclick="showPhotoModal('{{ asset('storage/' . $absensi->foto_url) }}')"
                                        class="text-tertiary hover:text-primary font-medium text-body-md transition-colors flex items-center gap-1 focus:outline-none">
                                        <span class="material-symbols-outlined text-[18px]">photo_camera</span>
                                        Lihat
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    {{-- Photo Modal --}}
    <div id="photoModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/60 backdrop-blur-sm transition-opacity duration-300 opacity-0">
        <div class="relative bg-surface p-4 rounded-xl shadow-2xl max-w-3xl w-full mx-4 transform scale-95 transition-transform duration-300" id="photoModalContent">
            {{-- Header & Close Button --}}
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-title-md font-headline font-semibold text-on-surface">Bukti Absensi</h3>
                <button onclick="closePhotoModal()" class="text-on-surface-variant hover:text-error transition-colors focus:outline-none rounded-full p-1 hover:bg-error/10">
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>
            
            {{-- Image Container --}}
            <div class="flex justify-center bg-surface-container-low rounded-lg overflow-hidden border border-outline-variant">
                <img id="modalImage" src="" alt="Bukti Absensi" class="max-h-[70vh] object-contain">
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function showPhotoModal(imageUrl) {
        const modal = document.getElementById('photoModal');
        const modalContent = document.getElementById('photoModalContent');
        const modalImage = document.getElementById('modalImage');
        
        modalImage.src = imageUrl;
        modal.classList.remove('hidden');
        
        // Trigger reflow to apply transition
        void modal.offsetWidth;
        
        modal.classList.remove('opacity-0');
        modalContent.classList.remove('scale-95');
    }

    function closePhotoModal() {
        const modal = document.getElementById('photoModal');
        const modalContent = document.getElementById('photoModalContent');
        
        modal.classList.add('opacity-0');
        modalContent.classList.add('scale-95');
        
        // Wait for transition to finish before hiding
        setTimeout(() => {
            modal.classList.add('hidden');
            document.getElementById('modalImage').src = '';
        }, 300);
    }

    // Close on clicking outside the modal content
    document.getElementById('photoModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closePhotoModal();
        }
    });
</script>
@endpush
