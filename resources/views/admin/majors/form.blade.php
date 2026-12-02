@extends('layouts.app')

@section('title', ($major->exists ? 'Edit Jurusan' : 'Tambah Jurusan').' — LANGKAH')
@section('heading', $major->exists ? 'Edit jurusan' : 'Tambah jurusan')
@section('subheading', 'Data jurusan')

@section('content')
    <nav class="flex items-center gap-2 text-xs text-muted" aria-label="Breadcrumb">
        <a href="{{ route('admin.majors.index') }}" class="hover:text-ink">Data jurusan</a>
        <x-icon name="chevron-right" class="h-3 w-3" />
        <span class="text-ink">{{ $major->exists ? 'Edit' : 'Tambah' }}</span>
    </nav>

    <form method="POST" action="{{ $major->exists ? route('admin.majors.update', $major) : route('admin.majors.store') }}" class="mt-4 grid gap-5 lg:grid-cols-[1.55fr_1fr]">
        @csrf
        @if ($major->exists)
            @method('PUT')
        @endif

        <div class="card card-pad">
            <h1 class="text-lg font-bold tracking-tight">{{ $major->exists ? 'Perbarui data jurusan' : 'Jurusan baru' }}</h1>
            <p class="mt-1 text-sm text-muted">Informasi ini akan tampil pada halaman rekomendasi jurusan siswa.</p>

            <div class="mt-6 space-y-5">
                <div>
                    <label for="nama_jurusan" class="label">Nama jurusan</label>
                    <input id="nama_jurusan" name="nama_jurusan" type="text" value="{{ old('nama_jurusan', $major->nama_jurusan) }}" required class="input @error('nama_jurusan') input-error @enderror">
                    @error('nama_jurusan')<p class="error-text">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="bidang" class="label">Bidang</label>
                    <input id="bidang" name="bidang" type="text" list="bidang-list" value="{{ old('bidang', $major->bidang) }}" required class="input @error('bidang') input-error @enderror" placeholder="Teknologi Informasi">
                    <datalist id="bidang-list">
                        <option value="Teknologi Informasi">
                        <option value="Seni dan Kreatif">
                        <option value="Bisnis dan Manajemen">
                        <option value="Teknologi Manufaktur">
                    </datalist>
                    @error('bidang')<p class="error-text">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="deskripsi" class="label">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="6" required class="input @error('deskripsi') input-error @enderror">{{ old('deskripsi', $major->deskripsi) }}</textarea>
                    @error('deskripsi')<p class="error-text">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="skill" class="label">Skill</label>
                    <textarea id="skill" name="skill" rows="3" required class="input @error('skill') input-error @enderror" placeholder="Pemrograman, Logika, Basis Data">{{ old('skill', $major->skill) }}</textarea>
                    <p class="hint">Pisahkan dengan koma. Skill ini dipakai untuk menghitung kecocokan dengan profil siswa.</p>
                    @error('skill')<p class="error-text">{{ $message }}</p>@enderror
                </div>

                <div class="flex flex-col gap-3 border-t border-line pt-5 sm:flex-row sm:justify-end">
                    <a href="{{ route('admin.majors.index') }}" class="btn btn-outline">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </div>

        <aside class="space-y-5">
            <section class="rounded-[10px] border border-line bg-cream/60 p-5">
                <p class="text-sm font-semibold">Bagaimana kecocokan dihitung?</p>
                <p class="mt-2 text-sm leading-relaxed text-muted">
                    Setiap skill pada kolom skill dicocokkan dengan minat, keahlian, dan skill siswa.
                    Semakin banyak yang cocok, semakin tinggi skor yang tampil. Tidak ada data yang disembunyikan.
                </p>
            </section>
            @if ($major->exists)
                <section class="card card-pad">
                    <h2 class="text-sm font-semibold">Ringkasan</h2>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div class="flex justify-between gap-3">
                            <dt class="text-muted">Dibuat</dt>
                            <dd class="font-medium">{{ $major->created_at?->translatedFormat('d M Y') }}</dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-muted">Diperbarui</dt>
                            <dd class="font-medium">{{ $major->updated_at?->translatedFormat('d M Y') }}</dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-muted">Jumlah skill</dt>
                            <dd class="font-medium">{{ count($major->skill_list) }}</dd>
                        </div>
                    </dl>
                </section>
            @endif
        </aside>
    </form>
@endsection
