<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Masuk — LANGKAH')</title>
    @include('partials.theme-script')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-paper text-ink antialiased">
    <div class="grid min-h-screen lg:grid-cols-[1.08fr_0.92fr]">
        <div class="flex flex-col">
            <header class="flex items-center justify-between px-5 py-5 sm:px-8">
                <a href="{{ route('landing') }}" class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-md bg-yellow text-[17px] font-bold text-on-yellow">L</span>
                    <span class="text-[17px] font-bold tracking-tight">LANGKAH</span>
                </a>
                <div class="flex items-center gap-3">
                    <x-theme-toggle />
                    <a href="{{ route('landing') }}" class="text-sm font-medium text-muted hover:text-ink">Kembali ke beranda</a>
                </div>
            </header>

            <div class="flex flex-1 items-start justify-center px-5 pb-12 pt-4 sm:px-8 lg:items-center lg:pt-0">
                <div class="w-full max-w-[420px]">
                    @yield('content')
                </div>
            </div>
        </div>

        <aside class="hidden border-l border-line bg-cream lg:flex lg:flex-col lg:justify-between lg:p-12">
            <div class="max-w-md">
                @yield('side')
            </div>
            <div class="border-t border-ink/10 pt-6">
                <p class="text-xs leading-relaxed text-muted">
                    LANGKAH adalah ruang belajar mandiri untuk siswa SMK. Data profil dan karyamu
                    hanya digunakan untuk keperluan platform.
                </p>
            </div>
        </aside>
    </div>
</body>
</html>
