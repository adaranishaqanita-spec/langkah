@extends('layouts.app')

@section('title', 'Skill — LANGKAH')
@section('heading', 'Skill')
@section('subheading', 'Catat kemampuan dan perkembangannya')

@section('content')
    @php
        $average = $skills->count() ? round($skills->avg('level'), 1) : 0;
    @endphp

    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="page-title">Skill yang dikuasai</h1>
            <p class="page-subtitle">Tambahkan kemampuan yang sudah kamu pelajari. Nilailah dengan jujur agar rekomendasi tetap berguna.</p>
        </div>
        <div class="flex items-center gap-6 text-sm">
            <div>
                <p class="text-xs text-muted">Skill tercatat</p>
                <p class="mt-1 text-lg font-bold leading-none">{{ $skills->count() }}</p>
            </div>
            <div class="border-l border-line pl-6">
                <p class="text-xs text-muted">Rata-rata level</p>
                <p class="mt-1 text-lg font-bold leading-none">{{ $average }}<span class="text-xs font-medium text-muted">/5</span></p>
            </div>
        </div>
    </div>

    <div class="mt-6 grid gap-5 lg:grid-cols-[1.55fr_1fr]">
        <section class="card">
            <div class="border-b border-line px-5 py-4">
                <h2 class="text-sm font-semibold">Daftar skill</h2>
                <p class="mt-1 text-xs text-muted">Perbarui level ketika kemampuanmu berkembang.</p>
            </div>

            <div class="divide-y divide-line-soft">
                @forelse ($skills as $skill)
                    <div class="px-5 py-4">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <span class="flex h-8 w-8 items-center justify-center rounded-md bg-yellow-soft">
                                    <x-icon name="bolt" class="h-4 w-4 text-warning" />
                                </span>
                                <div>
                                    <p class="text-sm font-semibold">{{ $skill->nama_skill }}</p>
                                    <p class="mt-0.5 text-xs text-muted">{{ $skill->levelLabel() }} · level {{ $skill->level }}/5</p>
                                </div>
                            </div>
                            <form method="POST" action="{{ route('skills.update', $skill) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PUT')
                                <select name="level" class="input w-24 py-1.5 text-xs" aria-label="Level {{ $skill->nama_skill }}">
                                    @for ($i = 1; $i <= 5; $i++)
                                        <option value="{{ $i }}" @selected($skill->level === $i)>{{ $i }}</option>
                                    @endfor
                                </select>
                                <button type="submit" class="btn btn-outline btn-sm">Simpan</button>
                            </form>
                        </div>
                        <div class="mt-3 flex gap-1.5" aria-hidden="true">
                            @for ($i = 1; $i <= 5; $i++)
                                <span class="h-1.5 flex-1 rounded-sm {{ $i <= $skill->level ? 'bg-yellow-deep' : 'bg-line-soft' }}"></span>
                            @endfor
                        </div>
                        <form method="POST" action="{{ route('skills.destroy', $skill) }}" class="mt-2 text-right">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-[11px] font-medium text-muted hover:text-danger">Hapus skill</button>
                        </form>
                    </div>
                @empty
                    <div class="px-5 py-10 text-center">
                        <p class="text-sm font-semibold">Belum ada skill tercatat</p>
                        <p class="mt-1 text-sm text-muted">Mulai dari kemampuan yang paling kamu kuasai.</p>
                    </div>
                @endforelse
            </div>
        </section>

        <div class="space-y-5">
            <section class="card card-pad">
                <h2 class="text-sm font-semibold">Tambah skill</h2>
                <p class="mt-1 text-xs text-muted">Gunakan nama singkat dan jelas, misalnya “Figma” atau “Public Speaking”.</p>

                <form method="POST" action="{{ route('skills.store') }}" class="mt-4 space-y-4">
                    @csrf
                    <div>
                        <label for="nama_skill" class="label">Nama skill</label>
                        <input id="nama_skill" name="nama_skill" type="text" value="{{ old('nama_skill') }}" required class="input @error('nama_skill') input-error @enderror" placeholder="Contoh: JavaScript">
                        @error('nama_skill')<p class="error-text">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="level" class="label">Level</label>
                        <select id="level" name="level" class="input @error('level') input-error @enderror">
                            @foreach ([1 => 'Pemula', 2 => 'Dasar', 3 => 'Menengah', 4 => 'Terampil', 5 => 'Mahir'] as $value => $label)
                                <option value="{{ $value }}" @selected((int) old('level', 3) === $value)>{{ $value }} — {{ $label }}</option>
                            @endforeach
                        </select>
                        @error('level')<p class="error-text">{{ $message }}</p>@enderror
                    </div>
                    <button type="submit" class="btn btn-primary btn-block">
                        Tambahkan skill
                        <x-icon name="plus" class="h-4 w-4" />
                    </button>
                </form>
            </section>

            <section class="rounded-[10px] border border-line bg-cream/60 p-5">
                <p class="text-sm font-semibold">Panduan level</p>
                <ul class="mt-3 space-y-2 text-xs leading-relaxed text-muted">
                    <li><span class="font-semibold text-ink">1–2</span> — baru mengenal atau sedang belajar dasar.</li>
                    <li><span class="font-semibold text-ink">3</span> — mampu mengerjakan tugas dengan panduan.</li>
                    <li><span class="font-semibold text-ink">4</span> — mandiri mengerjakan proyek nyata.</li>
                    <li><span class="font-semibold text-ink">5</span> — mampu mengajarkan atau menangani kasus sulit.</li>
                </ul>
            </section>
        </div>
    </div>
@endsection
