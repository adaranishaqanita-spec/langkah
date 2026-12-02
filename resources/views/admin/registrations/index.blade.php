@extends('layouts.app')

@section('title', 'Pendaftaran PKL — LANGKAH')
@section('heading', 'Pendaftaran PKL')
@section('subheading', 'Tinjau dan ubah status pendaftaran')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="page-title">Pendaftaran PKL</h1>
            <p class="page-subtitle">Periksa pengajuan siswa dan tentukan status penerimaan.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.registrations.index') }}" class="mt-6 grid gap-3 sm:grid-cols-[1.4fr_1fr_auto]">
        <div class="relative">
            <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" />
            <input type="search" name="q" value="{{ request('q') }}" class="input pl-10" placeholder="Cari nama siswa">
        </div>
        <select name="status" class="input">
            <option value="">Semua status</option>
            <option value="menunggu" @selected(request('status') === 'menunggu')>Menunggu</option>
            <option value="diterima" @selected(request('status') === 'diterima')>Diterima</option>
            <option value="ditolak" @selected(request('status') === 'ditolak')>Ditolak</option>
        </select>
        <button type="submit" class="btn btn-dark">Terapkan</button>
    </form>

    <div class="card mt-6 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table min-w-[860px]">
                <thead>
                    <tr>
                        <th>Siswa</th>
                        <th>Posisi PKL</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th class="text-right">Ubah status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($registrations as $registration)
                        <tr>
                            <td>
                                <p class="font-medium">{{ $registration->user->name }}</p>
                                <p class="mt-1 text-xs text-muted">{{ $registration->user->sekolah }} · Kelas {{ $registration->user->kelas }}</p>
                            </td>
                            <td>
                                <p class="text-sm">{{ $registration->pkl->posisi }}</p>
                                <p class="mt-1 text-xs text-muted">{{ $registration->pkl->nama_perusahaan }}</p>
                            </td>
                            <td class="whitespace-nowrap text-sm text-muted">{{ $registration->tanggal_daftar->translatedFormat('d M Y') }}</td>
                            <td>
                                <span class="badge {{ $registration->status === 'diterima' ? 'badge-green' : ($registration->status === 'ditolak' ? 'badge-red' : 'badge-yellow') }}">
                                    {{ $registration->statusLabel() }}
                                </span>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.registrations.update', $registration) }}" class="flex items-center justify-end gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="input w-32 py-1.5 text-xs" aria-label="Status {{ $registration->user->name }}">
                                        <option value="menunggu" @selected($registration->status === 'menunggu')>Menunggu</option>
                                        <option value="diterima" @selected($registration->status === 'diterima')>Diterima</option>
                                        <option value="ditolak" @selected($registration->status === 'ditolak')>Ditolak</option>
                                    </select>
                                    <button type="submit" class="btn btn-outline btn-sm">Simpan</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-sm text-muted">Tidak ada pendaftaran pada filter ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5">{{ $registrations->links() }}</div>
@endsection
