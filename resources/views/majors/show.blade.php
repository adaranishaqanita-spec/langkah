@extends('layouts.app')

@section('title', $major->nama_jurusan.' — LANGKAH')
@section('heading', 'Detail jurusan')
@section('subheading', $major->bidang)

@section('content')
    <nav class="flex items-center gap-2 text-xs text-muted" aria-label="Breadcrumb">
        <a href="{{ route('majors.index') }}" class="hover:text-ink">Pilih jurusan</a>
        <x-icon name="chevron-right" class="h-3 w-3" />
        <span class="text-ink">{{ $major->nama_jurusan }}</span>
    </nav>

    <div class="mt-4 grid gap-5 lg:grid-cols-[1.55fr_1fr]">
        <div class="space-y-5">
            <section class="card card-pad">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-muted">{{ $major->bidang }}</p>
                        <h1 class="mt-2 text-2xl font-bold tracking-tight sm:text-3xl">{{ $major->nama_jurusan }}</h1>
                    </div>
                    <div class="text-right">
                        <p class="text-3xl font-bold leading-none">{{ $score }}%</p>
                        <p class="mt-1 text-xs text-muted">{{ \App\Support\Recommendation::label($score) }}</p>
                    </div>
                </div>
                <div class="progress mt-5"><span style="width: {{ $score }}%"></span></div>

                <div class="mt-6 border-t border-line pt-5">
                    <h2 class="text-sm font-semibold">Tentang jurusan ini</h2>
                    <p class="mt-2 text-sm leading-relaxed text-muted">{{ $major->deskripsi }}</p>
                </div>

                <div class="mt-6 border-t border-line pt-5">
                    <h2 class="text-sm font-semibold">Skill yang dipelajari</h2>
                    <div class="mt-3 flex flex-wrap gap-2">
                        @foreach ($major->skill_list as $skill)
                            <span class="badge badge-neutral">{{ $skill }}</span>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="card card-pad">
                <h2 class="text-sm font-semibold">Cara membaca kecocokan</h2>
                <p class="mt-2 text-sm leading-relaxed text-muted">
                    Skor dihitung dengan membandingkan skill jurusan dengan minat, keahlian, dan skill
                    yang tercatat di profilmu. Skor ini bukan penilaian kemampuan, melainkan petunjuk
                    seberapa dekat jurusan dengan data yang sudah kamu isi.
                </p>
                @if ($score === 0)
                    <div class="mt-4 rounded-lg border border-yellow-deep/40 bg-yellow-soft px-4 py-3 text-sm text-warning">
                        Profilmu belum memiliki data minat atau skill. <a href="{{ route('profile.edit') }}" class="font-semibold underline">Lengkapi profil</a> agar rekomendasi dapat dihitung.
                    </div>
                @endif
            </section>

            @if ($related->isNotEmpty())
                <section>
                    <h2 class="text-sm font-semibold">Jurusan lain di bidang yang sama</h2>
                    <div class="mt-3 divide-y divide-line border-y border-line">
                        @foreach ($related as $item)
                            <a href="{{ route('majors.show', $item) }}" class="flex items-center justify-between gap-4 py-4 hover:text-ink">
                                <div>
                                    <p class="text-sm font-medium">{{ $item->nama_jurusan }}</p>
                                    <p class="mt-1 text-xs text-muted">{{ $item->bidang }}</p>
                                </div>
                                <x-icon name="arrow-up-right" class="h-4 w-4 text-muted" />
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>

        <aside class="space-y-5 lg:sticky lg:top-24 lg:self-start">
            <section class="card card-pad">
                <p class="text-sm font-semibold">Simpan sebagai pilihan</p>
                <p class="mt-1.5 text-xs leading-relaxed text-muted">Kamu bisa menyimpan beberapa jurusan, lalu memilih satu sebagai pilihan utama.</p>

                @if ($saved)
                    <div class="mt-4 flex items-center gap-2 rounded-lg border border-success/20 bg-success-soft px-3 py-2 text-xs font-medium text-success">
                        <x-icon name="check-circle" class="h-4 w-4" />
                        Sudah tersimpan
                    </div>
                    <div class="mt-3 grid gap-2">
                        <form method="POST" action="{{ route('majors.save', $major) }}">
                            @csrf
                            <input type="hidden" name="primary" value="1">
                            <button type="submit" class="btn btn-primary btn-block">Jadikan pilihan utama</button>
                        </form>
                        <form method="POST" action="{{ route('majors.unsave', $major) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-ghost btn-block">Hapus dari pilihan</button>
                        </form>
                    </div>
                @else
                    <form method="POST" action="{{ route('majors.save', $major) }}" class="mt-4">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-block">
                            Simpan jurusan
                            <x-icon name="plus" class="h-4 w-4" />
                        </button>
                    </form>
                @endif
            </section>

            <section class="card card-pad">
                <h2 class="text-sm font-semibold">Ringkasan</h2>
                <dl class="mt-4 space-y-3 text-sm">
                    <div class="flex justify-between gap-3">
                        <dt class="text-muted">Bidang</dt>
                        <dd class="text-right font-medium">{{ $major->bidang }}</dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-muted">Jumlah skill</dt>
                        <dd class="font-medium">{{ count($major->skill_list) }}</dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-muted">Kecocokan</dt>
                        <dd class="font-medium">{{ $score }}%</dd>
                    </div>
                </dl>
            </section>

            <a href="{{ route('majors.index') }}" class="btn btn-outline btn-block">Kembali ke daftar</a>
        </aside>
    </div>
@endsection
