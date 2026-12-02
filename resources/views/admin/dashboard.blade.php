@extends('layouts.app')

@section('title', 'Ringkasan Admin — LANGKAH')
@section('heading', 'Ringkasan')
@section('subheading', 'Kondisi platform dan aktivitas terbaru')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="page-title">Selamat datang, {{ explode(' ', trim(auth()->user()->name))[0] }}.</h1>
            <p class="page-subtitle">Pantau data siswa, PKL, dan pendaftaran dari satu halaman.</p>
        </div>
        <a href="{{ route('admin.pkls.create') }}" class="btn btn-primary shrink-0">Tambah data PKL</a>
    </div>

    <section class="mt-6 grid grid-cols-2 divide-x divide-line rounded-[10px] border border-line bg-surface sm:grid-cols-4">
        @foreach ([
            ['label' => 'Siswa terdaftar', 'value' => $stats['siswa'], 'route' => route('admin.students.index')],
            ['label' => 'Data jurusan', 'value' => $stats['major'], 'route' => route('admin.majors.index')],
            ['label' => 'Data PKL', 'value' => $stats['pkl'], 'route' => route('admin.pkls.index')],
            ['label' => 'Total pendaftar', 'value' => $stats['pendaftar'], 'route' => route('admin.registrations.index')],
        ] as $stat)
            <a href="{{ $stat['route'] }}" class="px-5 py-4 hover:bg-paper/70">
                <p class="text-2xl font-bold tracking-tight">{{ $stat['value'] }}</p>
                <p class="mt-1 text-xs text-muted">{{ $stat['label'] }}</p>
            </a>
        @endforeach
    </section>

    <div class="mt-5 grid items-start gap-5 lg:grid-cols-[1.55fr_1fr]">
        <section class="card overflow-hidden">
            <div class="flex items-center justify-between gap-4 border-b border-line px-5 py-4">
                <div>
                    <h2 class="text-sm font-semibold">Pendaftaran terbaru</h2>
                    <p class="mt-1 text-xs text-muted">Enam pengajuan terakhir dari siswa.</p>
                </div>
                <a href="{{ route('admin.registrations.index') }}" class="text-xs font-semibold hover:underline">Lihat semua</a>
            </div>

            @if ($recent->isEmpty())
                <div class="px-5 py-10 text-center text-sm text-muted">Belum ada pendaftaran PKL.</div>
            @else
                <div class="overflow-x-auto">
                    <table class="table min-w-[620px]">
                        <thead>
                            <tr>
                                <th>Siswa</th>
                                <th>Posisi</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($recent as $registration)
                                <tr>
                                    <td>
                                        <p class="font-medium">{{ $registration->user->name }}</p>
                                        <p class="text-xs text-muted">{{ $registration->user->sekolah }}</p>
                                    </td>
                                    <td>
                                        <p class="text-sm">{{ $registration->pkl->posisi }}</p>
                                        <p class="text-xs text-muted">{{ $registration->pkl->nama_perusahaan }}</p>
                                    </td>
                                    <td class="whitespace-nowrap text-sm text-muted">{{ $registration->tanggal_daftar->translatedFormat('d M Y') }}</td>
                                    <td>
                                        <span class="badge {{ $registration->status === 'diterima' ? 'badge-green' : ($registration->status === 'ditolak' ? 'badge-red' : 'badge-yellow') }}">
                                            {{ $registration->statusLabel() }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <div class="space-y-5">
            <section class="card card-pad">
                <h2 class="text-sm font-semibold">Pendaftaran per bulan</h2>
                <p class="mt-1 text-xs text-muted">Enam bulan terakhir.</p>

                <div class="mt-6 flex h-36 items-end gap-3 border-b border-line pb-px">
                    @foreach ($months as $month)
                        <div class="flex flex-1 flex-col items-center justify-end gap-2">
                            <span class="text-[11px] font-medium text-muted">{{ $month->count ?: '' }}</span>
                            <div class="w-full rounded-t-sm bg-yellow" style="height: {{ max(4, round(($month->count / $max) * 100)) }}px"></div>
                            <span class="text-[11px] text-muted">{{ $month->label }}</span>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="card">
                <div class="border-b border-line px-5 py-4">
                    <h2 class="text-sm font-semibold">Perlu ditinjau</h2>
                    <p class="mt-1 text-xs text-muted">Pendaftaran dengan status menunggu.</p>
                </div>
                <div class="flex items-center justify-between gap-4 px-5 py-4">
                    <div>
                        <p class="text-sm font-medium">Pendaftaran menunggu</p>
                        <p class="mt-1 text-xs text-muted">Tinjau dan tentukan statusnya.</p>
                    </div>
                    <span class="text-lg font-bold">{{ $pendingCount }}</span>
                </div>
                <div class="border-t border-line-soft px-5 py-3">
                    <a href="{{ route('admin.registrations.index', ['status' => 'menunggu']) }}" class="text-xs font-semibold hover:underline">Buka daftar pendaftaran</a>
                </div>
            </section>
        </div>
    </div>

    <section class="mt-5 grid gap-5 sm:grid-cols-2">
        <a href="{{ route('admin.majors.index') }}" class="card card-pad flex items-start justify-between gap-4 hover:border-ink/20">
            <div>
                <h2 class="text-sm font-semibold">Kelola jurusan</h2>
                <p class="mt-1 text-xs leading-relaxed text-muted">Perbarui deskripsi dan daftar skill yang dipelajari.</p>
            </div>
            <x-icon name="arrow-up-right" class="h-4 w-4 text-muted" />
        </a>
        <a href="{{ route('admin.careers.index') }}" class="card card-pad flex items-start justify-between gap-4 hover:border-ink/20">
            <div>
                <h2 class="text-sm font-semibold">Kelola karier</h2>
                <p class="mt-1 text-xs leading-relaxed text-muted">Jaga informasi jalur karier tetap relevan dengan jurusan.</p>
            </div>
            <x-icon name="arrow-up-right" class="h-4 w-4 text-muted" />
        </a>
    </section>
@endsection
