@extends('layouts.app')

@section('title', 'Beranda — LANGKAH')
@section('heading', 'Beranda')
@section('subheading', 'Ringkasan perjalanan belajarmu')

@section('content')
    @php
        $completion = $user->completion();
        $nextStep = collect($steps)->first(fn ($step) => ! $step['done']);
        $allStepsDone = $nextStep === null;
        $nextStep ??= collect($steps)->last();
        $primaryMajor = $user->primaryMajor();
        $registration = $user->registrations->first();
    @endphp

    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="page-title">Selamat datang, {{ explode(' ', trim($user->name))[0] }}.</h1>
            <p class="page-subtitle">Ini ringkasan langkah yang sudah kamu tempuh dan yang bisa dilanjutkan hari ini.</p>
        </div>
        <a href="{{ route('profile.edit') }}" class="btn btn-outline shrink-0">Kelola profil</a>
    </div>

    <div class="mt-6 grid gap-5 lg:grid-cols-[1.55fr_1fr]">
        <div class="space-y-5">
            {{-- Langkah selanjutnya --}}
            <section class="card card-pad">
                <div class="flex items-start justify-between gap-4">
                    <div class="min-w-0">
                        <p class="text-sm font-semibold">Kelengkapan profil</p>
                        <p class="mt-1 text-sm text-muted">Data yang lengkap membuat rekomendasi lebih relevan.</p>
                    </div>
                    <p class="shrink-0 text-2xl font-bold tracking-tight">{{ $completion }}%</p>
                </div>
                <div class="progress mt-4"><span style="width: {{ max(2, $completion) }}%"></span></div>

                <div class="mt-6 border-t border-line pt-5">
                    <p class="text-xs font-semibold uppercase tracking-wide text-muted">
                        {{ $allStepsDone ? 'Status langkah awal' : 'Langkah berikutnya' }}
                    </p>
                    <div class="mt-2 flex flex-wrap items-center justify-between gap-3">
                        <p class="text-base font-semibold">
                            {{ $allStepsDone ? 'Semua langkah awal sudah selesai' : $nextStep['label'] }}
                        </p>
                        @if ($allStepsDone)
                            <a href="{{ route('profile.edit') }}" class="btn btn-outline btn-sm">
                                Perbarui profil
                                <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                            </a>
                        @else
                            <a href="{{ $nextStep['route'] }}" class="btn btn-primary btn-sm">
                                Lanjutkan
                                <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                            </a>
                        @endif
                    </div>
                </div>

                <ul class="mt-5 divide-y divide-line-soft border-t border-line">
                    @foreach ($steps as $step)
                        <li class="flex items-center justify-between gap-4 py-3">
                            <a href="{{ $step['route'] }}" class="flex items-center gap-3 text-sm {{ $step['done'] ? 'text-muted' : 'font-medium text-ink' }}">
                                <span class="flex h-5 w-5 items-center justify-center rounded-full border {{ $step['done'] ? 'border-success/30 bg-success-soft text-success' : 'border-line text-transparent' }}">
                                    <x-icon name="check" class="h-3 w-3" />
                                </span>
                                <span class="{{ $step['done'] ? 'line-through decoration-line' : '' }}">{{ $step['label'] }}</span>
                            </a>
                            @if (! $step['done'])
                                <a href="{{ $step['route'] }}" class="text-xs font-semibold text-ink hover:underline">Buka</a>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </section>

            {{-- Jurusan --}}
            <section class="card">
                <div class="flex items-center justify-between gap-4 border-b border-line px-5 py-4">
                    <div>
                        <h2 class="text-sm font-semibold">Rekomendasi jurusan</h2>
                        <p class="mt-1 text-xs text-muted">Berdasarkan minat, keahlian, dan skill yang kamu isi.</p>
                    </div>
                    <a href="{{ route('majors.index') }}" class="text-xs font-semibold hover:underline">Lihat semua</a>
                </div>
                <div class="divide-y divide-line-soft">
                    @foreach ($majors as $item)
                        <a href="{{ route('majors.show', $item->major) }}" class="flex items-center gap-4 px-5 py-4 hover:bg-paper/70">
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold">{{ $item->major->nama_jurusan }}</p>
                                <p class="mt-1 text-xs text-muted">{{ $item->major->bidang }}</p>
                            </div>
                            <div class="w-24 shrink-0">
                                <div class="progress"><span style="width: {{ $item->score }}%"></span></div>
                                <p class="mt-1 text-right text-[11px] text-muted">{{ $item->score }}% cocok</p>
                            </div>
                        </a>
                    @endforeach
                    @if ($majors->isEmpty())
                        <p class="px-5 py-6 text-sm text-muted">Belum ada data jurusan.</p>
                    @endif
                </div>
            </section>

            {{-- PKL --}}
            <section class="card">
                <div class="flex items-center justify-between gap-4 border-b border-line px-5 py-4">
                    <div>
                        <h2 class="text-sm font-semibold">Peluang PKL untukmu</h2>
                        <p class="mt-1 text-xs text-muted">Posisi yang masih tersedia dan relevan dengan profilmu.</p>
                    </div>
                    <a href="{{ route('pkls.index') }}" class="text-xs font-semibold hover:underline">Cari PKL</a>
                </div>
                <div class="divide-y divide-line-soft">
                    @foreach ($pkls as $item)
                        <a href="{{ route('pkls.show', $item->pkl) }}" class="flex items-start justify-between gap-4 px-5 py-4 hover:bg-paper/70">
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold">{{ $item->pkl->posisi }}</p>
                                <p class="mt-1 text-xs text-muted">{{ $item->pkl->nama_perusahaan }} · {{ $item->pkl->lokasi }}</p>
                            </div>
                            <span class="badge badge-neutral shrink-0">{{ $item->score }}% cocok</span>
                        </a>
                    @endforeach
                    @if ($pkls->isEmpty())
                        <p class="px-5 py-6 text-sm text-muted">Belum ada peluang PKL yang tersedia.</p>
                    @endif
                </div>
            </section>
        </div>

        <div class="space-y-5">
            {{-- Profil --}}
            <section class="card card-pad">
                <div class="flex items-center gap-3">
                    @if ($user->profile?->foto)
                        <img src="{{ $user->profile->foto_url }}" alt="Foto profil {{ $user->name }}" class="h-12 w-12 rounded-lg object-cover">
                    @else
                        <span class="avatar h-12 w-12 text-base">{{ mb_substr($user->name, 0, 1) }}</span>
                    @endif
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold">{{ $user->name }}</p>
                        <p class="mt-0.5 truncate text-xs text-muted">{{ $user->sekolah ?? 'Sekolah belum diisi' }}</p>
                    </div>
                </div>

                <dl class="mt-5 space-y-3 border-t border-line pt-4 text-sm">
                    <div class="flex justify-between gap-4">
                        <dt class="text-muted">Kelas</dt>
                        <dd class="font-medium">{{ $user->kelas ?: '—' }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-muted">Jurusan pilihan</dt>
                        <dd class="text-right font-medium">{{ $primaryMajor?->nama_jurusan ?? 'Belum dipilih' }}</dd>
                    </div>
                    <div class="flex justify-between gap-4">
                        <dt class="text-muted">Tujuan karier</dt>
                        <dd class="max-w-[60%] text-right font-medium">{{ $user->profile?->tujuan_karier ?: 'Belum diisi' }}</dd>
                    </div>
                </dl>

                <div class="mt-5 flex items-center gap-2 border-t border-line pt-4 text-xs text-muted">
                    <x-icon name="map-pin" class="h-3.5 w-3.5" />
                    {{ $user->sekolah ?? 'Lengkapi asal sekolah' }}
                </div>
            </section>

            {{-- Pendaftaran --}}
            <section class="card card-pad">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-sm font-semibold">Pendaftaran PKL</h2>
                    <a href="{{ route('registrations.index') }}" class="text-xs font-semibold hover:underline">Riwayat</a>
                </div>
                @if ($registration)
                    <div class="mt-4 border-t border-line pt-4">
                        <p class="text-sm font-semibold">{{ $registration->pkl->posisi }}</p>
                        <p class="mt-1 text-xs text-muted">{{ $registration->pkl->nama_perusahaan }}</p>
                        <div class="mt-3 flex items-center justify-between gap-3">
                            <span class="badge {{ $registration->status === 'diterima' ? 'badge-green' : ($registration->status === 'ditolak' ? 'badge-red' : 'badge-yellow') }}">
                                {{ $registration->statusLabel() }}
                            </span>
                            <span class="text-[11px] text-muted">{{ $registration->tanggal_daftar->translatedFormat('d M Y') }}</span>
                        </div>
                    </div>
                @else
                    <p class="mt-3 text-sm leading-relaxed text-muted">Kamu belum mendaftar PKL. Lihat peluang yang tersedia dan pilih yang paling sesuai.</p>
                    <a href="{{ route('pkls.index') }}" class="btn btn-outline btn-sm mt-4">Cari peluang PKL</a>
                @endif
            </section>

            {{-- Karier --}}
            <section class="card card-pad">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-sm font-semibold">Arah karier</h2>
                    <a href="{{ route('careers.index') }}" class="text-xs font-semibold hover:underline">Jelajahi</a>
                </div>
                <ul class="mt-4 divide-y divide-line-soft border-t border-line">
                    @foreach ($careers as $item)
                        <li class="py-3">
                            <p class="text-sm font-medium">{{ $item->career->nama_karier }}</p>
                            <p class="mt-1 text-xs text-muted">{{ $item->career->bidang }} · {{ $item->score }}% cocok</p>
                        </li>
                    @endforeach
                </ul>
            </section>
        </div>
    </div>
@endsection
