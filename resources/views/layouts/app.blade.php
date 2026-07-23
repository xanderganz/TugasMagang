<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Panel Admin Sekolah Digital - Sistem Manajemen Sekolah">
    <link rel="icon" href="{{ asset('logo.png') }}" type="image/png">
    <title>Admin Sekolah Digital</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com" rel="preconnect">
    <link crossorigin href="https://fonts.gstatic.com" rel="preconnect">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            darkMode: "class",
            theme: {
                extend: {
                    colors: {
                        "surface-container-high": "#ddeaf2",
                        "outline-variant": "#e4beba",
                        "surface-container-low": "#e9f6fd",
                        "surface-container-lowest": "#ffffff",
                        "on-primary-container": "#ffe0dd",
                        "surface-container-highest": "#d7e4ec",
                        "secondary-fixed": "#ffe16e",
                        "outline": "#8f706c",
                        "on-primary-fixed": "#410003",
                        "secondary": "#705d00",
                        "on-surface-variant": "#5b403d",
                        "tertiary": "#004f9d",
                        "error": "#ba1a1a",
                        "on-error-container": "#93000a",
                        "primary": "#a20513",
                        "primary-container": "#c62828",
                        "on-background": "#111d23",
                        "inverse-surface": "#263238",
                        "surface-dim": "#cfdce4",
                        "secondary-container": "#fdd835",
                        "on-tertiary": "#ffffff",
                        "primary-fixed-dim": "#ffb4ac",
                        "on-tertiary-container": "#dee8ff",
                        "surface": "#f4faff",
                        "primary-fixed": "#ffdad6",
                        "tertiary-container": "#1967c2",
                        "background": "#f4faff",
                        "surface-container": "#e3f0f8",
                        "on-secondary-container": "#705e00",
                        "on-secondary": "#ffffff",
                        "secondary-fixed-dim": "#e8c41d",
                        "on-primary": "#ffffff",
                        "surface-variant": "#d7e4ec",
                        "inverse-on-surface": "#e6f3fb",
                        "inverse-primary": "#ffb4ac",
                        "surface-tint": "#b91d20",
                        "error-container": "#ffdad6",
                        "surface-bright": "#f4faff",
                        "on-surface": "#111d23",
                        "on-primary-fixed-variant": "#93000e",
                        "on-error": "#ffffff",
                        "success": "#2E7D32",
                        "success-container": "#e8f5e9",
                        "warning": "#EF6C00",
                    },
                    borderRadius: {
                        DEFAULT: "0.25rem",
                        lg: "0.5rem",
                        xl: "0.75rem",
                        full: "9999px",
                    },
                    spacing: {
                        "margin-mobile": "16px",
                        "container-max": "1280px",
                        "gutter": "24px",
                        "margin-desktop": "48px",
                        "base": "8px",
                        "component-gap": "16px",
                        "page-margin-desktop": "32px",
                        "sidebar-width": "260px",
                        "page-margin-mobile": "16px",
                    },
                    fontFamily: {
                        "headline": ["Manrope", "sans-serif"],
                        "body": ["Inter", "sans-serif"],
                        "label": ["Inter", "sans-serif"],
                    },
                    fontSize: {
                        "display-lg": ["48px", { lineHeight: "56px", letterSpacing: "-0.02em", fontWeight: "700" }],
                        "headline-lg": ["32px", { lineHeight: "40px", fontWeight: "600" }],
                        "headline-md": ["24px", { lineHeight: "32px", fontWeight: "600" }],
                        "title-md": ["20px", { lineHeight: "28px", fontWeight: "600" }],
                        "body-lg": ["18px", { lineHeight: "28px", fontWeight: "400" }],
                        "body-md": ["16px", { lineHeight: "24px", fontWeight: "400" }],
                        "label-md": ["14px", { lineHeight: "20px", letterSpacing: "0.05em", fontWeight: "500" }],
                        "label-sm": ["12px", { lineHeight: "16px", fontWeight: "500" }],
                    },
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .material-symbols-outlined.fill {
            font-variation-settings: 'FILL' 1;
        }
        .input-focus-ring:focus {
            outline: none;
            border-color: #a20513;
            box-shadow: 0 0 0 2px rgba(162, 5, 19, 0.15);
        }
        .sidebar-overlay {
            background: rgba(0,0,0,0.4);
            backdrop-filter: blur(4px);
        }
    </style>
    @stack('styles')
</head>
<body class="font-body text-body-md text-on-surface bg-background antialiased overflow-x-hidden">

    {{-- ===== SIDEBAR ===== --}}
    <aside id="sidebar" class="bg-primary-container text-on-primary fixed left-0 top-0 h-screen w-sidebar-width flex flex-col py-6 z-40 transform -translate-x-full md:translate-x-0 transition-transform duration-300 shadow-lg md:shadow-none">
        {{-- Logo --}}
        <div class="px-6 mb-8 flex flex-col gap-2">
            <div class="flex items-center gap-3 mb-2">
                <div class="w-20 h-20 flex items-center justify-center overflow-hidden">
                    <img src="{{ asset('logo.png') }}" alt="Logo Sekolah" class="w-full h-full object-contain drop-shadow-md">
                </div>
                <div class="text-title-md font-headline font-bold text-white">Admin Panel</div>
            </div>
            <p class="text-white/70 text-label-md font-label">School Management</p>
        </div>

        {{-- Navigation --}}
        <nav class="flex-1 overflow-y-auto w-full px-2">
            <ul class="space-y-1">
                @php
                    $currentRoute = Route::currentRouteName();
                    $menuItems = [
                        ['route' => 'guru.index', 'icon' => 'person_4', 'label' => 'Guru'],
                        ['route' => 'mapel.index', 'icon' => 'book_5', 'label' => 'Mapel'],
                        ['route' => 'kelas.index', 'icon' => 'meeting_room', 'label' => 'Kelas'],
                        ['route' => 'murid.index', 'icon' => 'group', 'label' => 'Murid'],
                        ['route' => 'jadwal.index', 'icon' => 'calendar_month', 'label' => 'Jadwal'],
                        ['route' => 'rekap.index', 'icon' => 'assignment', 'label' => 'Rekap Absensi'],
                    ];
                @endphp

                @foreach ($menuItems as $item)
                    <li>
                        @if ($currentRoute === $item['route'])
                            <a class="flex items-center gap-3 px-4 py-3 text-on-secondary-container bg-secondary-container rounded-lg mx-2 transition-all shadow-sm font-semibold" href="{{ route($item['route']) }}">
                                <span class="material-symbols-outlined fill">{{ $item['icon'] }}</span>
                                <span class="text-body-lg font-body font-medium">{{ $item['label'] }}</span>
                            </a>
                        @else
                            <a class="flex items-center gap-3 px-4 py-3 text-white/90 hover:bg-white/10 transition-colors duration-200 rounded-lg mx-2" href="{{ route($item['route']) }}">
                                <span class="material-symbols-outlined">{{ $item['icon'] }}</span>
                                <span class="text-body-lg font-body">{{ $item['label'] }}</span>
                            </a>
                        @endif
                    </li>
                @endforeach
            </ul>
        </nav>

        {{-- Logout --}}
        <div class="px-4 mt-auto pt-4 border-t border-white/20">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-4 py-3 text-white/90 hover:bg-white/10 transition-colors duration-200 rounded-lg">
                    <span class="material-symbols-outlined">logout</span>
                    <span class="text-body-lg font-body">Logout</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Mobile Sidebar Overlay --}}
    <div id="sidebar-overlay" class="fixed inset-0 sidebar-overlay z-30 hidden md:hidden" onclick="toggleSidebar()"></div>

    {{-- ===== TOP BAR ===== --}}
    <header class="bg-surface border-b border-outline-variant fixed top-0 w-full md:w-[calc(100%-260px)] md:ml-sidebar-width h-16 flex justify-between items-center px-gutter z-20 transition-all duration-300">
        <div class="flex items-center gap-4">
            <button class="md:hidden text-on-surface-variant hover:text-primary transition-colors focus:outline-none" onclick="toggleSidebar()">
                <span class="material-symbols-outlined text-2xl">menu</span>
            </button>
            <h1 class="text-title-md font-headline font-extrabold text-primary hidden sm:block">Sekolah Digital</h1>
        </div>
        <div class="flex items-center gap-component-gap">
            <div class="h-8 w-px bg-outline-variant mx-1"></div>
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full bg-primary-container flex items-center justify-center">
                    <span class="material-symbols-outlined fill text-on-primary text-[18px]">person</span>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="hidden sm:block">
                    @csrf
                    <button type="submit" class="text-on-surface-variant hover:text-primary text-body-md font-body font-medium transition-colors">Logout</button>
                </form>
            </div>
        </div>
    </header>

    {{-- ===== MAIN CONTENT ===== --}}
    <main class="md:ml-sidebar-width mt-16 p-page-margin-mobile md:p-page-margin-desktop min-h-[calc(100vh-4rem)] max-w-[1280px] mx-auto flex flex-col gap-gutter">
        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="flex items-start gap-3 bg-error-container border border-error/20 text-on-error-container px-4 py-3 rounded-lg">
                <span class="material-symbols-outlined fill text-error mt-0.5">error</span>
                <div>
                    @foreach ($errors->all() as $error)
                        <p class="font-body text-body-md">{{ $error }}</p>
                    @endforeach
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDelete(event, form, message) {
            event.preventDefault();
            Swal.fire({
                title: 'Konfirmasi',
                text: message,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        }
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            sidebar.classList.toggle('-translate-x-full');
            overlay.classList.toggle('hidden');
        }
        function togglePw(btn) {
            const input = btn.parentElement.querySelector('input');
            const icon = btn.querySelector('.material-symbols-outlined');
            if (input.type === 'password') {
                input.type = 'text';
                icon.textContent = 'visibility';
            } else {
                input.type = 'password';
                icon.textContent = 'visibility_off';
            }
        }
    </script>
    @stack('scripts')
</body>
</html>