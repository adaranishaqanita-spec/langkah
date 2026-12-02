@extends('layouts.auth')

@section('title', 'Daftar — LANGKAH')

@section('side')
    <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-muted">Mulai perjalananmu</p>
    <h2 class="mt-4 text-[32px] font-bold leading-tight tracking-tight">
        Satu profil yang jujur adalah awal yang baik.
    </h2>
    <p class="mt-4 text-sm leading-relaxed text-muted">
        Tidak perlu menunggu punya banyak karya. Isi apa yang sudah ada, lalu kembangkan sedikit demi sedikit.
    </p>

    <ul class="mt-10 space-y-4">
        @foreach ([
            'Rekomendasi jurusan berdasarkan minat dan skill',
            'Pencatatan skill dan portofolio dalam satu tempat',
            'Informasi PKL beserta status pendaftaran',
            'Panduan karier yang bisa dipelajari sejak sekolah',
        ] as $item)
            <li class="flex gap-3 border-t border-ink/10 pt-4 text-sm text-muted">
                <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-ink" />
                {{ $item }}
            </li>
        @endforeach
    </ul>
@endsection

@section('content')
    <h1 class="text-3xl font-bold tracking-tight">Buat akun siswa</h1>
    <p class="mt-2 text-sm leading-relaxed text-muted">
        Isi data di bawah ini. Kolom bertanda <span class="font-medium text-ink">*</span> wajib diisi.
    </p>

    <form method="POST" action="{{ route('register.store') }}" class="mt-8 space-y-5" novalidate>
        @csrf

        <div>
            <label for="name" class="label">Nama lengkap <span class="text-danger">*</span></label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name" class="input @error('name') input-error @enderror" placeholder="Nama sesuai data sekolah">
            @error('name')<p class="error-text">{{ $message }}</p>@enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="username" class="label">Username <span class="text-danger">*</span></label>
                <input id="username" name="username" type="text" value="{{ old('username') }}" required autocomplete="username" class="input @error('username') input-error @enderror" placeholder="contoh: aulia">
                @error('username')<p class="error-text">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="nisn" class="label">NISN <span class="text-danger">*</span></label>
                <input id="nisn" name="nisn" type="text" inputmode="numeric" value="{{ old('nisn') }}" required class="input @error('nisn') input-error @enderror" placeholder="10 digit NISN">
                @error('nisn')<p class="error-text">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label for="email" class="label">Email <span class="text-danger">*</span></label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="input @error('email') input-error @enderror" placeholder="nama@email.com">
            @error('email')<p class="error-text">{{ $message }}</p>@enderror
        </div>

        <div class="grid gap-5 sm:grid-cols-[1.5fr_1fr]">
            <div>
                <label for="sekolah" class="label">Asal sekolah <span class="text-danger">*</span></label>
                <input id="sekolah" name="sekolah" type="text" value="{{ old('sekolah') }}" required class="input @error('sekolah') input-error @enderror" placeholder="SMK Negeri ...">
                @error('sekolah')<p class="error-text">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="kelas" class="label">Kelas <span class="text-danger">*</span></label>
                <select id="kelas" name="kelas" required class="input @error('kelas') input-error @enderror">
                    <option value="">Pilih kelas</option>
                    @foreach (['X', 'XI', 'XII'] as $kelas)
                        <option value="{{ $kelas }}" @selected(old('kelas') === $kelas)>{{ $kelas }}</option>
                    @endforeach
                </select>
                @error('kelas')<p class="error-text">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <label for="password" class="label">Password <span class="text-danger">*</span></label>
                <input id="password" name="password" type="password" required autocomplete="new-password" class="input @error('password') input-error @enderror" placeholder="Minimal 8 karakter">
                @error('password')<p class="error-text">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="password_confirmation" class="label">Konfirmasi password <span class="text-danger">*</span></label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="input" placeholder="Ulangi password">
            </div>
        </div>

        <div>
            <label class="flex items-start gap-2.5 text-sm leading-relaxed text-muted">
                <input type="checkbox" name="terms" value="1" class="mt-0.5 h-4 w-4 rounded border-line text-ink focus:ring-yellow" @checked(old('terms')) required>
                <span>Saya menyetujui syarat dan kebijakan layanan LANGKAH serta penggunaan data untuk keperluan platform.</span>
            </label>
            @error('terms')<p class="error-text">{{ $message }}</p>@enderror
        </div>

        <button type="submit" class="btn btn-primary btn-block">
            Buat akun
            <x-icon name="arrow-right" class="h-4 w-4" />
        </button>
    </form>

    <p class="mt-6 text-sm text-muted">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="link">Masuk di sini</a>
    </p>
@endsection
