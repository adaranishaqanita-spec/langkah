@extends('layouts.app')

@section('title', 'Info PKL — LANGKAH')
@section('heading', 'Info PKL')
@section('subheading', 'Peluang praktik kerja lapangan')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="page-title">Peluang PKL</h1>
            <p class="page-subtitle">Temukan tempat praktik yang relevan, baca persyaratannya, lalu daftar dari sini.</p>
        </div>
        <span class="badge badge-neutral self-start sm:self-auto">{{ $pkls->count() }} peluang ditemukan</span>
    </div>

    <form method="GET" action="{{ route('pkls.index') }}" class="mt-6 grid gap-3 sm:grid-cols-[1.4fr_1fr_1fr_auto]">
        <div class="relative">
            <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" />
            <input type="search" name="q" value="{{ request('q') }}" class="input pl-10" placeholder="Cari posisi, perusahaan, atau kota">
        </div>
        <select name="lokasi" class="input">
            <option value="">Semua lokasi</option>
            @foreach ($lokasi as $item)
                <option value="{{ $item }}" @selected(request('lokasi') === $item)>{{ $item }}</option>
            @endforeach
        </select>
        <select name="status" class="input">
            <option value="">Yang tersedia</option>
            <option value="semua" @selected(request('status') === 'semua')>Semua status</option>
        </select>
        <button type="submit" class="btn btn-dark">Cari</button>
    </form>

    <div class="mt-6 space-y-4">
        @forelse ($pkls as $item)
            <article class="card p-5">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="badge {{ $item->pkl->isOpen() ? 'badge-green' : 'badge-neutral' }}">
                                {{ $item->pkl->isOpen() ? 'Tersedia' : 'Ditutup' }}
                            </span>
                            @if ($appliedIds->contains($item->pkl->id))
                                <span class="badge badge-yellow">Sudah didaftar</span>
                            @endif
                        </div>
                        <h2 class="mt-3 text-base font-semibold">{{ $item->pkl->posisi }}</h2>
                        <p class="mt-1 text-sm text-muted">{{ $item->pkl->nama_perusahaan }} · {{ $item->pkl->lokasi }}</p>
                        <p class="mt-3 line-clamp-2 max-w-2xl text-sm leading-relaxed text-muted">{{ $item->pkl->deskripsi }}</p>
                        <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-muted">
                            <span class="flex items-center gap-1.5"><x-icon name="calendar" class="h-3.5 w-3.5" /> {{ $item->pkl->periode }}</span>
                            <span class="flex items-center gap-1.5"><x-icon name="briefcase" class="h-3.5 w-3.5" /> PKL siswa SMK</span>
                        </div>
                    </div>

                    <div class="flex shrink-0 items-center gap-5 border-t border-line pt-4 sm:border-0 sm:pt-0">
                        <div class="text-right">
                            <p class="text-lg font-bold leading-none">{{ $item->score }}%</p>
                            <p class="mt-1 text-[11px] text-muted">cocok</p>
                        </div>
                        <a href="{{ route('pkls.show', $item->pkl) }}" class="btn btn-outline btn-sm">
                            Lihat detail
                            <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                        </a>
                    </div>
                </div>
            </article>
        @empty
            <div class="empty-state">
                <p class="text-sm font-semibold">Belum ada peluang yang cocok</p>
                <p class="mt-1 text-sm text-muted">Coba ubah kata kunci atau pilih “Semua status”.</p>
                <a href="{{ route('pkls.index') }}" class="btn btn-outline btn-sm mt-4">Reset pencarian</a>
            </div>
        @endforelse
    </div>
@endsection
