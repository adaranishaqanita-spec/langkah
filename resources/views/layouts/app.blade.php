<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard — LANGKAH')</title>
    @include('partials.theme-script')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-paper text-ink antialiased">
    @php
        $user = auth()->user();
        $isAdmin = $user->isAdmin();
        $pending = $isAdmin
            ? \App\Models\PklRegistration::where('status', 'menunggu')->count()
            : $user->registrations()->where('status', 'menunggu')->count();
    @endphp

    <div id="sidebar-backdrop" class="fixed inset-0 z-40 hidden bg-black/30 dark:bg-black/60 lg:hidden" aria-hidden="true"></div>

    <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 hidden w-[248px] flex-col border-r border-line bg-cream lg:flex">
        <div class="flex h-16 shrink-0 items-center justify-between border-b border-ink/10 px-5">
            <a href="{{ $isAdmin ? route('admin.dashboard') : route('dashboard') }}" class="flex items-center gap-2.5">
                <span class="flex h-8 w-8 items-center justify-center rounded-md bg-yellow text-[15px] font-bold text-on-yellow">L</span>
                <span class="text-[16px] font-bold tracking-tight">LANGKAH</span>
            </a>
            <button type="button" id="sidebar-close" class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-ink/10 text-ink lg:hidden" aria-label="Tutup menu">
                <x-icon name="x" class="h-4 w-4" />
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto px-3 py-5" aria-label="Navigasi aplikasi">
            @if ($isAdmin)
                <p class="section-label px-3">Administrasi</p>
                <div class="mt-2 space-y-0.5">
                    <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}">
                        <x-icon name="home" /> Ringkasan
                    </a>
                    <a href="{{ route('admin.students.index') }}" class="sidebar-link {{ request()->routeIs('admin.students.*') ? 'is-active' : '' }}">
                        <x-icon name="users" /> Data siswa
                    </a>
                    <a href="{{ route('admin.majors.index') }}" class="sidebar-link {{ request()->routeIs('admin.majors.*') ? 'is-active' : '' }}">
                        <x-icon name="academic-cap" /> Data jurusan
                    </a>
                </div>

                <p class="section-label mt-6 px-3">PKL & karier</p>
                <div class="mt-2 space-y-0.5">
                    <a href="{{ route('admin.pkls.index') }}" class="sidebar-link {{ request()->routeIs('admin.pkls.*') ? 'is-active' : '' }}">
                        <x-icon name="briefcase" /> Data PKL
                    </a>
                    <a href="{{ route('admin.registrations.index') }}" class="sidebar-link {{ request()->routeIs('admin.registrations.*') ? 'is-active' : '' }}">
                        <x-icon name="document" /> Pendaftaran
                        @if ($pending > 0)
                            <span class="ml-auto text-[11px] font-bold text-warning">{{ $pending }}</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.careers.index') }}" class="sidebar-link {{ request()->routeIs('admin.careers.*') ? 'is-active' : '' }}">
                        <x-icon name="chart" /> Data karier
                    </a>
                </div>
            @else
                <p class="section-label px-3">Ruang belajar</p>
                <div class="mt-2 space-y-0.5">
                    <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'is-active' : '' }}">
                        <x-icon name="home" /> Beranda
                    </a>
                    <a href="{{ route('profile.edit') }}" class="sidebar-link {{ request()->routeIs('profile.*') ? 'is-active' : '' }}">
                        <x-icon name="user" /> Profil saya
                    </a>
                </div>

                <p class="section-label mt-6 px-3">Perjalanan</p>
                <div class="mt-2 space-y-0.5">
                    <a href="{{ route('majors.index') }}" class="sidebar-link {{ request()->routeIs('majors.*') ? 'is-active' : '' }}">
                        <x-icon name="academic-cap" /> Pilih jurusan
                    </a>
                    <a href="{{ route('skills.index') }}" class="sidebar-link {{ request()->routeIs('skills.*') ? 'is-active' : '' }}">
                        <x-icon name="bolt" /> Skill
                    </a>
                    <a href="{{ route('portfolios.index') }}" class="sidebar-link {{ request()->routeIs('portfolios.*') ? 'is-active' : '' }}">
                        <x-icon name="folder" /> Portofolio
                    </a>
                </div>

                <p class="section-label mt-6 px-3">Persiapan</p>
                <div class="mt-2 space-y-0.5">
                    <a href="{{ route('pkls.index') }}" class="sidebar-link {{ request()->routeIs('pkls.*') ? 'is-active' : '' }}">
                        <x-icon name="briefcase" /> Info PKL
                    </a>
                    <a href="{{ route('registrations.index') }}" class="sidebar-link {{ request()->routeIs('registrations.*') ? 'is-active' : '' }}">
                        <x-icon name="document" /> Pendaftaran
                        @if ($pending > 0)
                            <span class="ml-auto text-[11px] font-bold text-warning">{{ $pending }}</span>
                        @endif
                    </a>
                    <a href="{{ route('careers.index') }}" class="sidebar-link {{ request()->routeIs('careers.*') ? 'is-active' : '' }}">
                        <x-icon name="chart" /> Karier
                    </a>
                </div>
            @endif
        </nav>

        <div class="shrink-0 border-t border-ink/10 p-3">
            <div class="flex items-center gap-3 rounded-lg px-2 py-2">
                @if ($user->profile?->foto)
                    <img src="{{ $user->profile->foto_url }}" alt="" class="h-9 w-9 rounded-lg object-cover">
                @else
                    <span class="avatar h-9 w-9 text-xs">{{ mb_substr($user->name, 0, 1) }}</span>
                @endif
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-semibold">{{ $user->name }}</p>
                    <p class="truncate text-[11px] text-muted">{{ $isAdmin ? 'Admin platform' : ($user->kelas ? 'Kelas '.$user->kelas.' · '.$user->sekolah : 'Siswa') }}</p>
                </div>
            </div>
            <div class="mt-1 grid grid-cols-2 gap-1">
                <a href="{{ route('landing') }}" class="btn btn-ghost btn-sm w-full justify-center">Lihat situs</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-ghost btn-sm w-full justify-center">Keluar</button>
                </form>
            </div>
        </div>
    </aside>

    <div class="lg:pl-[248px]">
        <header class="sticky top-0 z-30 border-b border-line bg-surface/95">
            <div class="flex h-16 items-center gap-3 px-4 sm:px-6 lg:px-8">
                <button type="button" id="sidebar-open" class="inline-flex h-9 w-9 items-center justify-center rounded-md border border-line text-ink lg:hidden" aria-label="Buka menu">
                    <x-icon name="menu" class="h-5 w-5" />
                </button>

                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-semibold">@yield('heading', $isAdmin ? 'Administrasi' : 'Ruang belajar')</p>
                    <p class="hidden truncate text-xs text-muted sm:block">@yield('subheading', $isAdmin ? 'Kelola data platform LANGKAH' : 'Langkah kecil, arah yang lebih jelas')</p>
                </div>

                <div class="hidden items-center gap-2 text-xs text-muted sm:flex">
                    <x-icon name="calendar" class="h-4 w-4" />
                    {{ now()->translatedFormat('d F Y') }}
                </div>
                <span class="badge badge-neutral hidden sm:inline-flex">{{ $isAdmin ? 'Admin' : 'Siswa' }}</span>
                <x-theme-toggle />
            </div>
        </header>

        <main class="mx-auto max-w-[1120px] px-4 py-7 sm:px-6 lg:px-8 lg:py-9">
            @include('partials.flash')
            @yield('content')
        </main>
    </div>

    <script>
        (function () {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            const open = document.getElementById('sidebar-open');
            const close = document.getElementById('sidebar-close');

            function setSidebar(show) {
                if (!sidebar || !backdrop) return;
                sidebar.classList.toggle('hidden', !show);
                sidebar.classList.toggle('flex', show);
                backdrop.classList.toggle('hidden', !show);
                document.body.classList.toggle('overflow-hidden', show);
            }

            open?.addEventListener('click', () => setSidebar(true));
            close?.addEventListener('click', () => setSidebar(false));
            backdrop?.addEventListener('click', () => setSidebar(false));
            window.addEventListener('keydown', (e) => { if (e.key === 'Escape') setSidebar(false); });
        })();
    </script>
</body>
</html>
