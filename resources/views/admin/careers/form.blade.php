@extends('layouts.app')

@section('title', ($career->exists ? 'Edit Karier' : 'Tambah Karier').' — LANGKAH')
@section('heading', $career->exists ? 'Edit karier' : 'Tambah karier')
@section('subheading', 'Data jalur karier')

@section('content')
    <nav class="flex items-center gap-2 text-xs text-muted" aria-label="Breadcrumb">
        <a href="{{ route('admin.careers.index') }}" class="hover:text-ink">Data karier</a>
        <x-icon name="chevron-right" class="h-3 w-3" />
        <span class="text-ink">{{ $career->exists ? 'Edit' : 'Tambah' }}</span>
    </nav>

    <form method="POST" action="{{ $career->exists ? route('admin.careers.update', $career) : route('admin.careers.store') }}" class="mt-4 grid gap-5 lg:grid-cols-[1.55fr_1fr]">
        @csrf
        @if ($career->exists)
            @method('PUT')
        @endif

        <div class="card card-pad">
            <h1 class="text-lg font-bold tracking-tight">{{ $career->exists ? 'Perbarui data karier' : 'Jalur karier baru' }}</h1>
            <p class="mt-1 text-sm text-muted">Tulis deskripsi singkat dan skill yang relevan agar mudah dipahami siswa.</p>

            <div class="mt-6 space-y-5">
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="nama_karier" class="label">Nama karier</label>
                        <input id="nama_karier" name="nama_karier" type="text" value="{{ old('nama_karier', $career->nama_karier) }}" required class="input @error('nama_karier') input-error @enderror">
                        @error('nama_karier')<p class="error-text">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="bidang" class="label">Bidang</label>
                        <input id="bidang" name="bidang" type="text" list="career-bidang" value="{{ old('bidang', $career->bidang) }}" required class="input @error('bidang') input-error @enderror">
                        <datalist id="career-bidang">
                            <option value="Teknologi Informasi">
                            <option value="Seni dan Kreatif">
                            <option value="Bisnis dan Manajemen">
                            <option value="Teknologi Manufaktur">
                        </datalist>
                        @error('bidang')<p class="error-text">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div>
                    <label for="deskripsi" class="label">Deskripsi</label>
                    <textarea id="deskripsi" name="deskripsi" rows="6" required class="input @error('deskripsi') input-error @enderror">{{ old('deskripsi', $career->deskripsi) }}</textarea>
                    @error('deskripsi')<p class="error-text">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label for="skill" class="label">Skill</label>
                    <textarea id="skill" name="skill" rows="3" required class="input @error('skill') input-error @enderror" placeholder="HTML, CSS, JavaScript">{{ old('skill', $career->skill) }}</textarea>
                    <p class="hint">Pisahkan dengan koma.</p>
                    @error('skill')<p class="error-text">{{ $message }}</p>@enderror
                </div>

                <div class="flex flex-col gap-3 border-t border-line pt-5 sm:flex-row sm:justify-end">
                    <a href="{{ route('admin.careers.index') }}" class="btn btn-outline">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </div>

        <aside class="space-y-5">
            <section class="rounded-[10px] border border-line bg-cream/60 p-5">
                <p class="text-sm font-semibold">Kaitan dengan jurusan</p>
                <p class="mt-2 text-sm leading-relaxed text-muted">
                    Gunakan nama bidang yang sama dengan data jurusan agar siswa dapat melihat hubungan
                    antara jurusan, skill, dan jalur karier.
                </p>
            </section>
            @if ($career->exists)
                <section class="card card-pad">
                    <h2 class="text-sm font-semibold">Ringkasan</h2>
                    <dl class="mt-4 space-y-3 text-sm">
                        <div class="flex justify-between gap-3">
                            <dt class="text-muted">Jumlah skill</dt>
                            <dd class="font-medium">{{ count($career->skillList()) }}</dd>
                        </div>
                        <div class="flex justify-between gap-3">
                            <dt class="text-muted">Diperbarui</dt>
                            <dd class="font-medium">{{ $career->updated_at?->translatedFormat('d M Y') }}</dd>
                        </div>
                    </dl>
                </section>
            @endif
        </aside>
    </form>
@endsection
