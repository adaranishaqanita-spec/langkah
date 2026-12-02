@extends('layouts.app')

@section('title', $pkl->posisi.' — LANGKAH')
@section('heading', 'Detail PKL')
@section('subheading', $pkl->nama_perusahaan)

@section('content')
    <nav class="flex items-center gap-2 text-xs text-muted" aria-label="Breadcrumb">
        <a href="{{ route('pkls.index') }}" class="hover:text-ink">Info PKL</a>
        <x-icon name="chevron-right" class="h-3 w-3" />
        <span class="truncate text-ink">{{ $pkl->posisi }}</span>
    </nav>

    @error('pkl')
        <div class="mt-4 rounded-lg border border-danger/20 bg-danger-soft px-4 py-3 text-sm text-danger">{{ $message }}</div>
    @enderror

    <div class="mt-4 grid gap-5 lg:grid-cols-[1.55fr_1fr]">
        <div class="space-y-5">
            <section class="card card-pad">
                <div class="flex flex-wrap items-start justify-between gap-4">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="badge {{ $pkl->isOpen() ? 'badge-green' : 'badge-neutral' }}">{{ $pkl->isOpen() ? 'Tersedia' : 'Ditutup' }}</span>
                            @if ($registration)
                                <span class="badge {{ $registration->status === 'diterima' ? 'badge-green' : ($registration->status === 'ditolak' ? 'badge-red' : 'badge-yellow') }}">
                                    Pendaftaran: {{ $registration->statusLabel() }}
                                </span>
                            @endif
                        </div>
                        <h1 class="mt-3 text-2xl font-bold tracking-tight sm:text-3xl">{{ $pkl->posisi }}</h1>
                        <p class="mt-1 text-sm text-muted">{{ $pkl->nama_perusahaan }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-3xl font-bold leading-none">{{ $score }}%</p>
                        <p class="mt-1 text-xs text-muted">{{ \App\Support\Recommendation::label($score) }}</p>
                    </div>
                </div>

                <div class="mt-5 grid grid-cols-2 gap-4 border-y border-line py-4 text-sm sm:grid-cols-3">
                    <div>
                        <p class="text-xs text-muted">Lokasi</p>
                        <p class="mt-1 font-medium">{{ $pkl->lokasi }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-muted">Periode</p>
                        <p class="mt-1 font-medium">{{ $pkl->periode }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-muted">Status</p>
                        <p class="mt-1 font-medium">{{ $pkl->isOpen() ? 'Menerima pendaftaran' : 'Pendaftaran ditutup' }}</p>
                    </div>
                </div>

                <div class="mt-5">
                    <h2 class="text-sm font-semibold">Deskripsi pekerjaan</h2>
                    <p class="mt-2 text-sm leading-relaxed text-muted">{{ $pkl->deskripsi }}</p>
                </div>
            </section>

            <section class="card card-pad">
                <h2 class="text-sm font-semibold">Persyaratan</h2>
                <ul class="mt-3 space-y-2.5">
                    @foreach ($pkl->requirementList() as $requirement)
                        <li class="flex gap-3 text-sm text-muted">
                            <x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-ink" />
                            {{ $requirement }}
                        </li>
                    @endforeach
                </ul>
            </section>

            @if ($pkl->fasilitas)
                <section class="card card-pad">
                    <h2 class="text-sm font-semibold">Fasilitas dan manfaat</h2>
                    <p class="mt-2 text-sm leading-relaxed text-muted">{{ $pkl->fasilitas }}</p>
                </section>
            @endif
        </div>

        <aside class="space-y-5 lg:sticky lg:top-24 lg:self-start">
            <section class="card card-pad">
                <h2 class="text-sm font-semibold">Kecocokan dengan profilmu</h2>
                <div class="mt-3 flex items-end justify-between gap-3">
                    <p class="text-3xl font-bold leading-none">{{ $score }}%</p>
                    <p class="text-xs text-muted">{{ \App\Support\Recommendation::label($score) }}</p>
                </div>
                <div class="progress mt-3"><span style="width: {{ $score }}%"></span></div>
                <p class="mt-3 text-xs leading-relaxed text-muted">
                    Dihitung dari minat dan skill di profilmu. <a href="{{ route('profile.edit') }}" class="font-semibold text-ink underline">Perbarui profil</a>
                </p>

                <div class="mt-5 border-t border-line pt-4">
                    @if ($registration)
                        <p class="text-sm font-semibold">Kamu sudah mendaftar</p>
                        <p class="mt-1 text-xs text-muted">Tanggal daftar {{ $registration->tanggal_daftar->translatedFormat('d F Y') }}</p>
                        <a href="{{ route('registrations.index') }}" class="btn btn-outline btn-block mt-3">Lihat status</a>
                    @elseif ($pkl->isOpen())
                        <form method="POST" action="{{ route('pkls.register', $pkl) }}">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-block">
                                Daftar PKL ini
                                <x-icon name="arrow-right" class="h-4 w-4" />
                            </button>
                        </form>
                        <p class="mt-2 text-center text-[11px] text-muted">Pastikan profil dan portofoliomu sudah lengkap.</p>
                    @else
                        <button type="button" class="btn btn-outline btn-block" disabled>Pendaftaran ditutup</button>
                    @endif
                </div>
            </section>

            <section class="card card-pad">
                <h2 class="text-sm font-semibold">Informasi perusahaan</h2>
                <dl class="mt-4 space-y-3 text-sm">
                    <div>
                        <dt class="text-xs text-muted">Perusahaan</dt>
                        <dd class="mt-0.5 font-medium">{{ $pkl->nama_perusahaan }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs text-muted">Lokasi</dt>
                        <dd class="mt-0.5 font-medium">{{ $pkl->lokasi }}</dd>
                    </div>
                    @if ($pkl->kontak)
                        <div>
                            <dt class="text-xs text-muted">Kontak</dt>
                            <dd class="mt-0.5 font-medium break-all">{{ $pkl->kontak }}</dd>
                        </div>
                    @endif
                </dl>
            </section>

            <a href="{{ route('pkls.index') }}" class="btn btn-outline btn-block">Kembali ke daftar PKL</a>
        </aside>
    </div>
@endsection
