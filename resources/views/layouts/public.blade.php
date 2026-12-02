<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="LANGKAH membantu siswa SMK mengenali potensi diri, memilih jurusan, mengembangkan skill, membangun portofolio, dan mempersiapkan PKL serta karier.">
    <title>@yield('title', 'LANGKAH — Langkah Awal Menuju Masa Depan')</title>
    @include('partials.theme-script')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-paper text-ink antialiased">
    <header class="sticky top-0 z-40 border-b border-line bg-paper/95">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6 lg:px-8">
            <a href="{{ url('/') }}" class="flex items-center gap-2.5" aria-label="LANGKAH — Beranda">
                <span class="flex h-9 w-9 items-center justify-center rounded-md bg-yellow text-[17px] font-bold text-on-yellow">L</span>
                <span class="text-[17px] font-bold tracking-tight text-ink">LANGKAH</span>
            </a>

            <nav class="hidden items-center gap-7 text-sm font-medium text-muted md:flex" aria-label="Navigasi utama">
                <a href="{{ route('landing') }}" class="hover:text-ink {{ request()->routeIs('landing') ? 'text-ink' : '' }}">Beranda</a>
                <a href="{{ route('how-it-works') }}" class="hover:text-ink {{ request()->routeIs('how-it-works') ? 'text-ink' : '' }}">Cara Kerja</a>
                <a href="{{ route('landing') }}#fitur" class="hover:text-ink">Fitur</a>
                <a href="{{ route('landing') }}#pkl" class="hover:text-ink">PKL</a>
            </nav>

            <div class="flex items-center gap-2">
                <x-theme-toggle />

                <div class="hidden items-center gap-3 md:flex">
                    @auth
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="btn btn-primary btn-sm">
                            Buka dashboard
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-ghost btn-sm">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-primary btn-sm">Daftar</a>
                    @endauth
                </div>

                <button type="button" id="nav-toggle" class="inline-flex h-9 w-9 items-center justify-center rounded-md border border-line bg-surface text-ink md:hidden" aria-expanded="false" aria-controls="mobile-nav" aria-label="Buka menu">
                    <x-icon name="menu" class="h-5 w-5" />
                </button>
            </div>
        </div>

        <div id="mobile-nav" class="hidden border-t border-line bg-paper px-4 pb-5 pt-2 md:hidden">
            <nav class="flex flex-col" aria-label="Navigasi seluler">
                <a href="{{ route('landing') }}" class="border-b border-line-soft py-3 text-sm font-medium">Beranda</a>
                <a href="{{ route('how-it-works') }}" class="border-b border-line-soft py-3 text-sm font-medium">Cara Kerja</a>
                <a href="{{ route('landing') }}#fitur" class="border-b border-line-soft py-3 text-sm font-medium">Fitur</a>
                <a href="{{ route('landing') }}#pkl" class="border-b border-line-soft py-3 text-sm font-medium">PKL</a>
            </nav>
            <div class="mt-4 flex flex-col gap-2">
                @auth
                    <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="btn btn-primary btn-block">Buka dashboard</a>
                @else
                    <a href="{{ route('register') }}" class="btn btn-primary btn-block">Daftar</a>
                    <a href="{{ route('login') }}" class="btn btn-outline btn-block">Masuk</a>
                @endauth
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="border-t border-line bg-surface">
        <div class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8">
            <div class="grid gap-10 md:grid-cols-[1.4fr_1fr_1fr_1fr]">
                <div>
                    <a href="{{ url('/') }}" class="flex items-center gap-2.5">
                        <span class="flex h-9 w-9 items-center justify-center rounded-md bg-yellow text-[17px] font-bold text-on-yellow">L</span>
                        <span class="text-[17px] font-bold tracking-tight">LANGKAH</span>
                    </a>
                    <p class="mt-4 max-w-xs text-sm leading-relaxed text-muted">
                        Ruang terarah bagi siswa SMK untuk mengenali diri, menyiapkan skill, dan melangkah menuju karier.
                    </p>
                </div>
                <div>
                    <p class="text-sm font-semibold text-ink">Platform</p>
                    <ul class="mt-3 space-y-2.5 text-sm text-muted">
                        <li><a href="{{ route('landing') }}#fitur" class="hover:text-ink">Fitur</a></li>
                        <li><a href="{{ route('how-it-works') }}" class="hover:text-ink">Cara kerja</a></li>
                        <li><a href="{{ route('landing') }}#pkl" class="hover:text-ink">Informasi PKL</a></li>
                        <li><a href="{{ route('landing') }}#karier" class="hover:text-ink">Persiapan karier</a></li>
                    </ul>
                </div>
                <div>
                    <p class="text-sm font-semibold text-ink">Mulai</p>
                    <ul class="mt-3 space-y-2.5 text-sm text-muted">
                        @guest
                            <li><a href="{{ route('register') }}" class="hover:text-ink">Buat akun siswa</a></li>
                            <li><a href="{{ route('login') }}" class="hover:text-ink">Masuk ke akun</a></li>
                        @else
                            <li><a href="{{ route('dashboard') }}" class="hover:text-ink">Dashboard siswa</a></li>
                            <li><a href="{{ route('profile.edit') }}" class="hover:text-ink">Profil saya</a></li>
                        @endguest
                        <li><a href="{{ route('landing') }}#tentang" class="hover:text-ink">Tentang LANGKAH</a></li>
                    </ul>
                </div>
                <div>
                    <p class="text-sm font-semibold text-ink">Kontak</p>
                    <ul class="mt-3 space-y-2.5 text-sm text-muted">
                        <li>halo@langkah.sch.id</li>
                        <li>Yogyakarta, Indonesia</li>
                        <li>Senin–Jumat, 08.00–16.00</li>
                    </ul>
                </div>
            </div>
            <div class="mt-10 flex flex-col gap-2 border-t border-line pt-5 text-xs text-muted sm:flex-row sm:items-center sm:justify-between">
                <p>&copy; {{ date('Y') }} LANGKAH. Dibuat untuk siswa SMK.</p>
                <p>Mengenali diri, menyiapkan langkah.</p>
            </div>
        </div>
    </footer>

    <script>
        (function () {
            const toggle = document.getElementById('nav-toggle');
            const mobile = document.getElementById('mobile-nav');
            if (!toggle || !mobile) return;
            toggle.addEventListener('click', () => {
                const open = mobile.classList.toggle('hidden');
                toggle.setAttribute('aria-expanded', String(!open));
                toggle.setAttribute('aria-label', open ? 'Buka menu' : 'Tutup menu');
            });
        })();
    </script>
</body>
</html>
