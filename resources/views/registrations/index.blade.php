@extends('layouts.app')

@section('title', 'Pendaftaran PKL — LANGKAH')
@section('heading', 'Pendaftaran PKL')
@section('subheading', 'Status dan riwayat pendaftaran')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="page-title">Pendaftaran saya</h1>
            <p class="page-subtitle">Pantau status pendaftaran PKL yang sudah kamu kirim.</p>
        </div>
        <a href="{{ route('pkls.index') }}" class="btn btn-primary shrink-0">Cari peluang lain</a>
    </div>

    @if ($registrations->isEmpty())
        <div class="empty-state mt-6 max-w-2xl">
            <span class="mx-auto flex h-10 w-10 items-center justify-center rounded-lg bg-yellow-soft">
                <x-icon name="document" class="h-5 w-5 text-warning" />
            </span>
            <p class="mt-4 text-sm font-semibold">Belum ada pendaftaran</p>
            <p class="mx-auto mt-1 max-w-sm text-sm leading-relaxed text-muted">Lihat peluang PKL yang tersedia, baca persyaratannya, lalu daftar pada posisi yang paling sesuai.</p>
            <a href="{{ route('pkls.index') }}" class="btn btn-primary btn-sm mt-5">Lihat peluang PKL</a>
        </div>
    @else
        <div class="card mt-6 overflow-hidden">
            <div class="hidden grid-cols-[1.5fr_1fr_0.8fr_0.7fr] gap-4 border-b border-line bg-paper px-5 py-3 text-[11px] font-semibold uppercase tracking-wide text-muted sm:grid">
                <span>Posisi</span>
                <span>Perusahaan</span>
                <span>Tanggal daftar</span>
                <span>Status</span>
            </div>
            <div class="divide-y divide-line-soft">
                @foreach ($registrations as $registration)
                    <div class="grid gap-2 px-5 py-4 sm:grid-cols-[1.5fr_1fr_0.8fr_0.7fr] sm:items-center sm:gap-4">
                        <div>
                            <a href="{{ route('pkls.show', $registration->pkl) }}" class="text-sm font-semibold hover:underline">{{ $registration->pkl->posisi }}</a>
                            <p class="mt-1 text-xs text-muted sm:hidden">{{ $registration->pkl->nama_perusahaan }}</p>
                        </div>
                        <p class="hidden text-sm text-muted sm:block">{{ $registration->pkl->nama_perusahaan }}</p>
                        <p class="text-xs text-muted sm:text-sm">{{ $registration->tanggal_daftar->translatedFormat('d M Y') }}</p>
                        <div>
                            <span class="badge {{ $registration->status === 'diterima' ? 'badge-green' : ($registration->status === 'ditolak' ? 'badge-red' : 'badge-yellow') }}">
                                {{ $registration->statusLabel() }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <p class="mt-4 text-xs leading-relaxed text-muted">
            Status “Menunggu” berarti pendaftaran sudah diterima sistem dan sedang ditinjau admin.
            Perubahan status akan terlihat di halaman ini.
        </p>
    @endif
@endsection
