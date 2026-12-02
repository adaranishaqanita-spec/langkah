@extends('layouts.app')

@section('title', ($portfolio->exists ? 'Edit Karya' : 'Tambah Karya').' — LANGKAH')
@section('heading', $portfolio->exists ? 'Edit karya' : 'Tambah karya')
@section('subheading', 'Portofolio')

@section('content')
    <nav class="flex items-center gap-2 text-xs text-muted" aria-label="Breadcrumb">
        <a href="{{ route('portfolios.index') }}" class="hover:text-ink">Portofolio</a>
        <x-icon name="chevron-right" class="h-3 w-3" />
        <span class="text-ink">{{ $portfolio->exists ? 'Edit karya' : 'Tambah karya' }}</span>
    </nav>

    <form method="POST" action="{{ $portfolio->exists ? route('portfolios.update', $portfolio) : route('portfolios.store') }}" enctype="multipart/form-data" class="mt-4 grid gap-5 lg:grid-cols-[1.55fr_1fr]">
        @csrf
        @if ($portfolio->exists)
            @method('PUT')
        @endif

        <div class="card card-pad">
            <h1 class="text-lg font-bold tracking-tight">{{ $portfolio->exists ? 'Perbarui detail karya' : 'Ceritakan karyamu' }}</h1>
            <p class="mt-1 text-sm text-muted">Tulis dengan jelas agar pembaca memahami masalah, proses, dan hasilnya.</p>

            <div class="mt-6 space-y-5">
                <div>
                    <label for="judul" class="label">Judul karya</label>
                    <input id="judul" name="judul" type="text" value="{{ old('judul', $portfolio->judul) }}" required class="input @error('judul') input-error @enderror" placeholder="Contoh: Website Profil Kelas">
                    @error('judul')<p class="error-text">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="deskripsi" class="label">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="7" required class="input @error('deskripsi') input-error @enderror" placeholder="Apa yang kamu buat, masalah apa yang diselesaikan, dan apa hasilnya?">{{ old('deskripsi', $portfolio->deskripsi) }}</textarea>
                    @error('deskripsi')<p class="error-text">{{ $message }}</p>@enderror
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="teknologi" class="label">Teknologi / alat</label>
                        <input id="teknologi" name="teknologi" type="text" value="{{ old('teknologi', $portfolio->teknologi) }}" class="input @error('teknologi') input-error @enderror" placeholder="Figma, Laravel, Canva">
                        @error('teknologi')<p class="error-text">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="tahun" class="label">Tahun</label>
                        <input id="tahun" name="tahun" type="number" min="2000" max="{{ date('Y') + 1 }}" value="{{ old('tahun', $portfolio->tahun) }}" required class="input @error('tahun') input-error @enderror">
                        @error('tahun')<p class="error-text">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="flex flex-col gap-3 border-t border-line pt-5 sm:flex-row sm:justify-end">
                    <a href="{{ route('portfolios.index') }}" class="btn btn-outline">Batal</a>
                    <button type="submit" class="btn btn-primary">{{ $portfolio->exists ? 'Simpan perubahan' : 'Tambahkan ke portofolio' }}</button>
                </div>
            </div>
        </div>

        <aside class="space-y-5">
            <section class="card card-pad">
                <h2 class="text-sm font-semibold">Gambar karya</h2>
                <p class="mt-1 text-xs text-muted">Opsional. Gunakan tangkapan layar atau foto hasil karya.</p>

                @if ($portfolio->gambar)
                    <img src="{{ $portfolio->gambar_url }}" alt="{{ $portfolio->judul }}" class="mt-4 h-40 w-full rounded-lg border border-line object-cover">
                @endif

                <label for="gambar" class="btn btn-outline btn-block mt-4 cursor-pointer">
                    <x-icon name="upload" class="h-4 w-4" />
                    {{ $portfolio->gambar ? 'Ganti gambar' : 'Pilih gambar' }}
                    <input id="gambar" name="gambar" type="file" accept="image/*" class="sr-only">
                </label>
                <p class="mt-2 text-[11px] leading-relaxed text-muted">JPG, PNG, atau WEBP. Maksimal 3 MB.</p>
                @error('gambar')<p class="error-text">{{ $message }}</p>@enderror
            </section>

            <section class="rounded-[10px] border border-line bg-cream/60 p-5">
                <p class="text-sm font-semibold">Agar karya mudah dinilai</p>
                <ul class="mt-3 space-y-2 text-xs leading-relaxed text-muted">
                    <li class="flex gap-2"><span class="text-ink">1.</span> Sebutkan peranmu dalam proyek.</li>
                    <li class="flex gap-2"><span class="text-ink">2.</span> Jelaskan masalah yang ingin diselesaikan.</li>
                    <li class="flex gap-2"><span class="text-ink">3.</span> Tulis teknologi atau alat yang dipakai.</li>
                    <li class="flex gap-2"><span class="text-ink">4.</span> Sebutkan hasil atau dampaknya.</li>
                </ul>
            </section>
        </aside>
    </form>
@endsection
