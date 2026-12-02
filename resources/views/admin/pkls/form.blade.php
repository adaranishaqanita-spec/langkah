@extends('layouts.app')

@section('title', ($pkl->exists ? 'Edit PKL' : 'Tambah PKL').' — LANGKAH')
@section('heading', $pkl->exists ? 'Edit data PKL' : 'Tambah data PKL')
@section('subheading', 'Informasi peluang PKL')

@section('content')
    <nav class="flex items-center gap-2 text-xs text-muted" aria-label="Breadcrumb">
        <a href="{{ route('admin.pkls.index') }}" class="hover:text-ink">Data PKL</a>
        <x-icon name="chevron-right" class="h-3 w-3" />
        <span class="text-ink">{{ $pkl->exists ? 'Edit' : 'Tambah' }}</span>
    </nav>

    <form method="POST" action="{{ $pkl->exists ? route('admin.pkls.update', $pkl) : route('admin.pkls.store') }}" class="mt-4 grid gap-5 lg:grid-cols-[1.55fr_1fr]">
        @csrf
        @if ($pkl->exists)
            @method('PUT')
        @endif

        <div class="card card-pad">
            <h1 class="text-lg font-bold tracking-tight">{{ $pkl->exists ? 'Perbarui peluang PKL' : 'Peluang PKL baru' }}</h1>
            <p class="mt-1 text-sm text-muted">Lengkapi informasi agar siswa dapat menilai kesesuaian sebelum mendaftar.</p>

            <div class="mt-6 space-y-5">
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="nama_perusahaan" class="label">Nama perusahaan</label>
                        <input id="nama_perusahaan" name="nama_perusahaan" type="text" value="{{ old('nama_perusahaan', $pkl->nama_perusahaan) }}" required class="input @error('nama_perusahaan') input-error @enderror">
                        @error('nama_perusahaan')<p class="error-text">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="posisi" class="label">Posisi</label>
                        <input id="posisi" name="posisi" type="text" value="{{ old('posisi', $pkl->posisi) }}" required class="input @error('posisi') input-error @enderror">
                        @error('posisi')<p class="error-text">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="lokasi" class="label">Lokasi</label>
                        <input id="lokasi" name="lokasi" type="text" value="{{ old('lokasi', $pkl->lokasi) }}" required class="input @error('lokasi') input-error @enderror">
                        @error('lokasi')<p class="error-text">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="periode" class="label">Periode</label>
                        <input id="periode" name="periode" type="text" value="{{ old('periode', $pkl->periode) }}" required class="input @error('periode') input-error @enderror" placeholder="Januari - April 2027">
                        @error('periode')<p class="error-text">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label for="deskripsi" class="label">Deskripsi pekerjaan</label>
                    <textarea id="deskripsi" name="deskripsi" rows="5" required class="input @error('deskripsi') input-error @enderror">{{ old('deskripsi', $pkl->deskripsi) }}</textarea>
                    @error('deskripsi')<p class="error-text">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="persyaratan" class="label">Persyaratan</label>
                    <textarea id="persyaratan" name="persyaratan" rows="5" required class="input @error('persyaratan') input-error @enderror" placeholder="Satu persyaratan per baris">{{ old('persyaratan', $pkl->persyaratan) }}</textarea>
                    <p class="hint">Tulis satu persyaratan per baris agar tampil sebagai daftar pada halaman detail.</p>
                    @error('persyaratan')<p class="error-text">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="fasilitas" class="label">Fasilitas dan manfaat</label>
                    <textarea id="fasilitas" name="fasilitas" rows="3" class="input @error('fasilitas') input-error @enderror">{{ old('fasilitas', $pkl->fasilitas) }}</textarea>
                    @error('fasilitas')<p class="error-text">{{ $message }}</p>@enderror
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="kontak" class="label">Kontak perusahaan</label>
                        <input id="kontak" name="kontak" type="text" value="{{ old('kontak', $pkl->kontak) }}" class="input @error('kontak') input-error @enderror" placeholder="email@perusahaan.com">
                        @error('kontak')<p class="error-text">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="status" class="label">Status</label>
                        <select id="status" name="status" class="input @error('status') input-error @enderror">
                            <option value="tersedia" @selected(old('status', $pkl->status) === 'tersedia')>Tersedia</option>
                            <option value="ditutup" @selected(old('status', $pkl->status) === 'ditutup')>Ditutup</option>
                        </select>
                        @error('status')<p class="error-text">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="flex flex-col gap-3 border-t border-line pt-5 sm:flex-row sm:justify-end">
                    <a href="{{ route('admin.pkls.index') }}" class="btn btn-outline">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </div>

        <aside class="space-y-5">
            <section class="rounded-[10px] border border-line bg-cream/60 p-5">
                <p class="text-sm font-semibold">Status pendaftaran</p>
                <p class="mt-2 text-sm leading-relaxed text-muted">
                    Siswa hanya dapat mendaftar pada PKL berstatus “Tersedia”. Mengubah status menjadi
                    “Ditutup” tidak menghapus pendaftaran yang sudah masuk.
                </p>
            </section>
            @if ($pkl->exists)
                <section class="card card-pad">
                    <h2 class="text-sm font-semibold">Ringkasan</h2>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div class="flex justify-between gap-3">
                            <dt class="text-muted">Pendaftar</dt>
                            <dd class="font-medium">{{ $pkl->registrations()->count() }}</dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-muted">Dibuat</dt>
                            <dd class="font-medium">{{ $pkl->created_at?->translatedFormat('d M Y') }}</dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-muted">Diperbarui</dt>
                            <dd class="font-medium">{{ $pkl->updated_at?->translatedFormat('d M Y') }}</dd>
                        </div>
                    </dl>
                </section>
            @endif
        </aside>
    </form>
@endsection
