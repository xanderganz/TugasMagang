<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Login Admin - Sistem Manajemen Sekolah Digital">
    <link rel="icon" href="{{ asset('logo.png') }}" type="image/png">
    <title>Login Admin - Sekolah Digital</title>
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
                        "outline-variant": "#e4beba",
                        "on-surface-variant": "#5b403d",
                        "outline": "#8f706c",
                        "primary": "#a20513",
                        "primary-container": "#c62828",
                        "on-primary": "#ffffff",
                        "on-primary-fixed-variant": "#93000e",
                        "on-surface": "#111d23",
                        "surface": "#f4faff",
                        "background": "#f4faff",
                        "secondary": "#705d00",
                        "secondary-container": "#fdd835",
                        "on-secondary-container": "#705e00",
                        "error": "#ba1a1a",
                        "error-container": "#ffdad6",
                        "on-error-container": "#93000a",
                    },
                    borderRadius: { DEFAULT: "0.25rem", lg: "0.5rem", xl: "0.75rem", full: "9999px" },
                    fontFamily: {
                        headline: ["Manrope", "sans-serif"],
                        body: ["Inter", "sans-serif"],
                        label: ["Inter", "sans-serif"],
                    },
                    fontSize: {
                        "headline-lg": ["32px", { lineHeight: "40px", fontWeight: "600" }],
                        "body-lg": ["18px", { lineHeight: "28px", fontWeight: "400" }],
                        "body-md": ["16px", { lineHeight: "24px", fontWeight: "400" }],
                        "label-md": ["14px", { lineHeight: "20px", letterSpacing: "0.05em", fontWeight: "500" }],
                    },
                },
            },
        }
    </script>
    <style>
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .input-focus-ring:focus {
            outline: none;
            border-color: #a20513;
            box-shadow: 0 0 0 2px rgba(162, 5, 19, 0.2);
        }
    </style>
</head>
<body class="bg-background min-h-screen flex items-center justify-center p-4 md:p-12 font-body text-body-md text-on-surface antialiased">

    <main class="w-full max-w-md">
        {{-- Login Card --}}
        <div class="bg-surface border border-outline-variant rounded-xl p-6 md:p-8 shadow-[0_4px_12px_rgba(0,0,0,0.05)] flex flex-col gap-6">

            {{-- Header --}}
            <div class="flex flex-col items-center text-center gap-4">
                <div class="w-24 h-24 flex items-center justify-center">
                    <img src="{{ asset('logo.png') }}" alt="Logo Sekolah" class="w-full h-full object-contain drop-shadow-lg">
                </div>
                <div>
                    <h1 class="font-headline text-headline-lg text-primary">Login Admin</h1>
                    <p class="font-body text-body-md text-on-surface-variant mt-1">Sistem Manajemen Sekolah Digital</p>
                </div>
            </div>

            {{-- Error Message --}}
            @if ($errors->any())
                <div class="flex items-center gap-3 bg-error-container border border-error/20 text-on-error-container px-4 py-3 rounded-lg">
                    <span class="material-symbols-outlined text-error" style="font-size:20px">error</span>
                    <span class="text-body-md">{{ $errors->first() }}</span>
                </div>
            @endif

            {{-- Login Form --}}
            <form class="flex flex-col gap-4 mt-2" method="POST" action="{{ route('login.post') }}">
                @csrf

                {{-- Email --}}
                <div class="flex flex-col gap-2">
                    <label class="font-label text-label-md text-on-surface-variant uppercase" for="email">Alamat Email</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">mail</span>
                        <input class="w-full bg-surface border border-outline-variant rounded-lg py-2.5 pl-10 pr-3 font-body text-body-md text-on-surface input-focus-ring transition-all duration-200"
                            id="email" name="email" type="email" value="{{ old('email') }}"
                            placeholder="admin@sekolah.edu" required autofocus>
                    </div>
                </div>

                {{-- Password --}}
                <div class="flex flex-col gap-2">
                    <label class="font-label text-label-md text-on-surface-variant uppercase" for="password">Kata Sandi</label>
                    <div class="relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant">lock</span>
                        <input class="w-full bg-surface border border-outline-variant rounded-lg py-2.5 pl-10 pr-10 font-body text-body-md text-on-surface input-focus-ring transition-all duration-200"
                            id="password" name="password" type="password"
                            placeholder="••••••••" required>
                        <button type="button" onclick="togglePw(this)" class="absolute right-3 top-1/2 -translate-y-1/2 text-on-surface-variant hover:text-primary transition-colors focus:outline-none">
                            <span class="material-symbols-outlined text-[20px]">visibility_off</span>
                        </button>
                    </div>
                </div>

                {{-- Submit Button --}}
                <button class="mt-4 w-full bg-primary hover:bg-on-primary-fixed-variant text-on-primary font-body text-body-lg font-semibold rounded-lg py-3 flex items-center justify-center gap-2 transition-colors duration-200 shadow-sm" type="submit">
                    <span>Masuk</span>
                    <span class="material-symbols-outlined">arrow_forward</span>
                </button>
            </form>

            {{-- Footer --}}
            <div class="mt-2 text-center">
                <p class="font-label text-label-md text-on-surface-variant uppercase">© {{ date('Y') }} Sekolah Digital</p>
            </div>
        </div>
    </main>

    <script>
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

</body>
</html>