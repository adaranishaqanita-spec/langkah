@extends('layouts.app')

@section('title', 'Pilih Jurusan — LANGKAH')
@section('heading', 'Pilih jurusan')
@section('subheading', 'Bandingkan arah yang sesuai dengan profilmu')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="page-title">Rekomendasi jurusan</h1>
            <p class="page-subtitle">Kecocokan dihitung dari minat, keahlian, dan skill yang sudah kamu isi. Gunakan sebagai bahan pertimbangan, bukan satu-satunya penentu.</p>
        </div>
        <a href="{{ route('profile.edit') }}" class="btn btn-outline shrink-0">Perbarui profil</a>
    </div>

    @if ($user->majors->isNotEmpty())
        <div class="mt-6 flex flex-wrap items-center gap-x-6 gap-y-2 rounded-[10px] border border-line bg-surface px-4 py-3 text-sm">
            <span class="text-xs font-semibold uppercase tracking-wide text-muted">Pilihan tersimpan</span>
            @foreach ($user->majors as $saved)
                <span class="font-medium {{ $saved->pivot->is_primary ? 'text-ink' : 'text-muted' }}">
                    {{ $saved->nama_jurusan }}
                    @if ($saved->pivot->is_primary)
                        <span class="text-[11px] font-semibold text-warning">· utama</span>
                    @endif
                </span>
            @endforeach
        </div>
    @endif

    <form method="GET" action="{{ route('majors.index') }}" class="mt-6 flex flex-col gap-3 sm:flex-row">
        <div class="relative flex-1">
            <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" />
            <input type="search" name="q" value="{{ request('q') }}" class="input pl-10" placeholder="Cari jurusan berdasarkan nama">
        </div>
        <select name="bidang" class="input sm:w-56">
            <option value="">Semua bidang</option>
            @foreach ($bidang as $item)
                <option value="{{ $item }}" @selected(request('bidang') === $item)>{{ $item }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-dark">Terapkan</button>
        @if (request()->filled('q') || request()->filled('bidang'))
            <a href="{{ route('majors.index') }}" class="btn btn-ghost">Reset</a>
        @endif
    </form>

    <div class="mt-6 grid gap-4 md:grid-cols-2">
        @forelse ($majors as $item)
            <article class="card flex flex-col p-5">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs text-muted">{{ $item->major->bidang }}</p>
                        <h2 class="mt-1.5 text-base font-semibold">{{ $item->major->nama_jurusan }}</h2>
                    </div>
                    <div class="shrink-0 text-right">
                        <p class="text-lg font-bold leading-none">{{ $item->score }}%</p>
                        <p class="mt-1 text-[11px] text-muted">{{ \App\Support\Recommendation::label($item->score) }}</p>
                    </div>
                </div>

                <div class="progress mt-4"><span style="width: {{ $item->score }}%"></span></div>

                <p class="mt-4 line-clamp-3 text-sm leading-relaxed text-muted">{{ $item->major->deskripsi }}</p>

                <div class="mt-4 flex flex-wrap gap-1.5">
                    @foreach (array_slice($item->major->skill_list, 0, 4) as $skill)
                        <span class="badge badge-neutral">{{ $skill }}</span>
                    @endforeach
                    @if (count($item->major->skill_list) > 4)
                        <span class="badge badge-neutral">+{{ count($item->major->skill_list) - 4 }}</span>
                    @endif
                </div>

                <div class="mt-5 flex items-center justify-between gap-3 border-t border-line-soft pt-4">
                    <a href="{{ route('majors.show', $item->major) }}" class="btn btn-outline btn-sm">Lihat detail</a>
                    @if ($selectedIds->contains($item->major->id))
                        <span class="flex items-center gap-1.5 text-xs font-semibold text-success">
                            <x-icon name="check" class="h-3.5 w-3.5" /> Tersimpan
                        </span>
                    @else
                        <form method="POST" action="{{ route('majors.save', $item->major) }}">
                            @csrf
                            <button type="submit" class="text-xs font-semibold text-ink hover:underline">Simpan pilihan</button>
                        </form>
                    @endif
                </div>
            </article>
        @empty
            <div class="empty-state md:col-span-2">
                <p class="text-sm font-semibold">Jurusan tidak ditemukan</p>
                <p class="mt-1 text-sm text-muted">Coba kata kunci lain atau hapus filter bidang.</p>
            </div>
        @endforelse
    </div>
@endsection
