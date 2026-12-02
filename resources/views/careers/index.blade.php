@extends('layouts.app')

@section('title', 'Karier — LANGKAH')
@section('heading', 'Persiapan karier')
@section('subheading', 'Jalur karier dan skill yang perlu disiapkan')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="page-title">Arah karier</h1>
            <p class="page-subtitle">Kenali peran yang relevan dengan jurusanmu, lalu lihat skill yang perlu dilatih sejak sekarang.</p>
        </div>
        <a href="{{ route('profile.edit') }}" class="btn btn-outline shrink-0">Perbarui profil</a>
    </div>

    <form method="GET" action="{{ route('careers.index') }}" class="mt-6 flex flex-col gap-3 sm:flex-row">
        <div class="relative flex-1">
            <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" />
            <input type="search" name="q" value="{{ request('q') }}" class="input pl-10" placeholder="Cari peran atau bidang karier">
        </div>
        <select name="bidang" class="input sm:w-64">
            <option value="">Semua bidang</option>
            @foreach ($bidang as $item)
                <option value="{{ $item }}" @selected(request('bidang') === $item)>{{ $item }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-dark">Terapkan</button>
    </form>

    <div class="mt-6 grid gap-4 md:grid-cols-2">
        @forelse ($careers as $item)
            <article class="card p-5">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs text-muted">{{ $item->career->bidang }}</p>
                        <h2 class="mt-1.5 text-base font-semibold">{{ $item->career->nama_karier }}</h2>
                    </div>
                    <div class="shrink-0 text-right">
                        <p class="text-lg font-bold leading-none">{{ $item->score }}%</p>
                        <p class="mt-1 text-[11px] text-muted">cocok</p>
                    </div>
                </div>
                <p class="mt-3 text-sm leading-relaxed text-muted">{{ $item->career->deskripsi }}</p>
                <div class="mt-4 border-t border-line-soft pt-3">
                    <p class="text-[11px] font-semibold uppercase tracking-wide text-muted">Skill yang perlu disiapkan</p>
                    <div class="mt-2 flex flex-wrap gap-1.5">
                        @foreach ($item->career->skillList() as $skill)
                            <span class="badge badge-neutral">{{ $skill }}</span>
                        @endforeach
                    </div>
                </div>
            </article>
        @empty
            <div class="empty-state md:col-span-2">
                <p class="text-sm font-semibold">Belum ada data karier yang cocok</p>
                <p class="mt-1 text-sm text-muted">Coba kata kunci lain atau pilih bidang yang berbeda.</p>
            </div>
        @endforelse
    </div>
@endsection
