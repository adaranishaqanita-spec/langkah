@extends('layouts.app')

@section('title', 'Portofolio — LANGKAH')
@section('heading', 'Portofolio')
@section('subheading', 'Karya dan bukti kemampuan')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="page-title">Portofolio karya</h1>
            <p class="page-subtitle">Simpan proyek nyata, jelaskan prosesnya, dan tunjukkan kemampuan yang kamu miliki.</p>
        </div>
        <a href="{{ route('portfolios.create') }}" class="btn btn-primary shrink-0">
            Tambah karya
            <x-icon name="plus" class="h-4 w-4" />
        </a>
    </div>

    @if ($portfolios->isEmpty())
        <div class="empty-state mt-6 max-w-2xl">
            <span class="mx-auto flex h-10 w-10 items-center justify-center rounded-lg bg-yellow-soft">
                <x-icon name="folder" class="h-5 w-5 text-warning" />
            </span>
            <p class="mt-4 text-sm font-semibold">Portofolio masih kosong</p>
            <p class="mx-auto mt-1 max-w-sm text-sm leading-relaxed text-muted">Mulai dari tugas sekolah, proyek lomba, atau karya yang kamu buat sendiri. Satu karya sudah cukup untuk memulai.</p>
            <a href="{{ route('portfolios.create') }}" class="btn btn-primary btn-sm mt-5">Tambah karya pertama</a>
        </div>
    @else
        <div class="mt-6 grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($portfolios as $portfolio)
                <article class="card overflow-hidden">
                    @if ($portfolio->gambar)
                        <img src="{{ $portfolio->gambar_url }}" alt="{{ $portfolio->judul }}" class="h-44 w-full object-cover">
                    @else
                        <div class="flex h-44 items-end justify-between bg-cream px-5 py-4">
                            <span class="text-4xl font-bold leading-none text-yellow-deep/80">{{ mb_substr($portfolio->judul, 0, 2) }}</span>
                            <x-icon name="folder" class="h-5 w-5 text-muted" />
                        </div>
                    @endif

                    <div class="p-5">
                        <div class="flex items-center justify-between gap-3">
                            <p class="text-xs text-muted">{{ $portfolio->tahun }}</p>
                            @if ($portfolio->teknologi)
                                <p class="truncate text-xs text-muted">{{ $portfolio->teknologi }}</p>
                            @endif
                        </div>
                        <h2 class="mt-2 text-base font-semibold">{{ $portfolio->judul }}</h2>
                        <p class="mt-2 line-clamp-3 text-sm leading-relaxed text-muted">{{ $portfolio->deskripsi }}</p>

                        <div class="mt-4 flex items-center justify-between gap-3 border-t border-line-soft pt-3">
                            <a href="{{ route('portfolios.edit', $portfolio) }}" class="text-xs font-semibold text-ink hover:underline">Edit karya</a>
                            <form method="POST" action="{{ route('portfolios.destroy', $portfolio) }}" onsubmit="return confirm('Hapus karya ini dari portofolio?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-medium text-muted hover:text-danger">Hapus</button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
@endsection
