@extends('layouts.auth')

@section('title', 'Masuk — LANGKAH')

@section('side')
    <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-muted">Selamat datang kembali</p>
    <h2 class="mt-4 text-[32px] font-bold leading-tight tracking-tight">
        Lanjutkan langkah kecil yang membawa perubahan besar.
    </h2>
    <p class="mt-4 text-sm leading-relaxed text-muted">
        Progresmu tersimpan. Setiap kali kembali, kamu bisa melanjutkan dari bagian yang terakhir kamu kerjakan.
    </p>

    <ol class="mt-10 space-y-5">
        @foreach ([
            ['title' => 'Kenali dirimu', 'desc' => 'Minat, keahlian, dan arah karier.'],
            ['title' => 'Tentukan pilihan', 'desc' => 'Jurusan dan skill yang ingin dikembangkan.'],
            ['title' => 'Siapkan bukti', 'desc' => 'Portofolio dan pendaftaran PKL.'],
        ] as $index => $step)
            <li class="flex gap-4 border-t border-ink/10 pt-4">
                <span class="text-xs font-bold text-muted">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                <div>
                    <p class="text-sm font-semibold">{{ $step['title'] }}</p>
                    <p class="mt-1 text-sm text-muted">{{ $step['desc'] }}</p>
                </div>
            </li>
        @endforeach
    </ol>
@endsection

@section('content')
    <h1 class="text-3xl font-bold tracking-tight">Masuk ke akunmu</h1>
    <p class="mt-2 text-sm leading-relaxed text-muted">
        Gunakan email atau username yang terdaftar untuk melanjutkan perjalanan.
    </p>

    @if (session('status'))
        <div class="mt-6 rounded-lg border border-success/20 bg-success-soft px-4 py-3 text-sm text-success">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('login.store') }}" class="mt-8 space-y-5" novalidate>
        @csrf

        <div>
            <label for="login" class="label">Email atau username</label>
            <input
                id="login"
                name="login"
                type="text"
                value="{{ old('login') }}"
                autocomplete="username"
                required
                autofocus
                placeholder="nama@email.com atau username"
                class="input @error('login') input-error @enderror"
            >
            @error('login')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <div class="mb-1.5 flex items-center justify-between">
                <label for="password" class="mb-0 block text-sm font-medium text-ink">Password</label>
                <span class="text-xs text-muted">Minimal 8 karakter</span>
            </div>
            <input
                id="password"
                name="password"
                type="password"
                autocomplete="current-password"
                required
                placeholder="Masukkan password"
                class="input @error('password') input-error @enderror"
            >
            @error('password')
                <p class="error-text">{{ $message }}</p>
            @enderror
        </div>

        <label class="flex items-center gap-2.5 text-sm text-muted">
            <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-line text-ink focus:ring-yellow" @checked(old('remember'))>
            Ingat saya di perangkat ini
        </label>

        <button type="submit" class="btn btn-primary btn-block">
            Masuk
            <x-icon name="arrow-right" class="h-4 w-4" />
        </button>
    </form>

    <p class="mt-6 text-sm text-muted">
        Belum punya akun?
        <a href="{{ route('register') }}" class="link">Buat akun siswa</a>
    </p>

    <div class="mt-8 rounded-lg border border-line bg-surface px-4 py-3">
        <p class="text-xs font-semibold text-ink">Akun demo</p>
        <p class="mt-1 text-xs leading-relaxed text-muted">
            Siswa: <span class="font-medium text-ink">siswa@langkah.test</span> · Admin: <span class="font-medium text-ink">admin@langkah.test</span><br>
            Password: <span class="font-medium text-ink">password</span>
        </p>
    </div>
@endsection
