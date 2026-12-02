@extends('layouts.app')

@section('title', 'Data PKL — LANGKAH')
@section('heading', 'Data PKL')
@section('subheading', 'Kelola peluang praktik kerja lapangan')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="page-title">Data PKL</h1>
            <p class="page-subtitle">Informasi posisi, perusahaan, persyaratan, dan status pendaftaran.</p>
        </div>
        <a href="{{ route('admin.pkls.create') }}" class="btn btn-primary shrink-0">Tambah PKL</a>
    </div>

    <form method="GET" action="{{ route('admin.pkls.index') }}" class="mt-6 flex flex-col gap-3 sm:flex-row">
        <div class="relative flex-1">
            <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" />
            <input type="search" name="q" value="{{ request('q') }}" class="input pl-10" placeholder="Cari posisi atau perusahaan">
        </div>
        <button type="submit" class="btn btn-dark">Cari</button>
        @if (request()->filled('q'))
            <a href="{{ route('admin.pkls.index') }}" class="btn btn-ghost">Reset</a>
        @endif
    </form>

    <div class="card mt-6 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table min-w-[820px]">
                <thead>
                    <tr>
                        <th>Posisi</th>
                        <th>Lokasi</th>
                        <th>Periode</th>
                        <th>Pendaftar</th>
                        <th>Status</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pkls as $pkl)
                        <tr>
                            <td>
                                <p class="font-medium">{{ $pkl->posisi }}</p>
                                <p class="mt-1 text-xs text-muted">{{ $pkl->nama_perusahaan }}</p>
                            </td>
                            <td class="text-sm text-muted">{{ $pkl->lokasi }}</td>
                            <td class="text-sm text-muted">{{ $pkl->periode }}</td>
                            <td class="text-sm">{{ $pkl->registrations_count }}</td>
                            <td>
                                <span class="badge {{ $pkl->isOpen() ? 'badge-green' : 'badge-neutral' }}">{{ $pkl->isOpen() ? 'Tersedia' : 'Ditutup' }}</span>
                            </td>
                            <td>
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.pkls.edit', $pkl) }}" class="btn btn-outline btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.pkls.destroy', $pkl) }}" onsubmit="return confirm('Hapus data PKL ini beserta pendaftarannya?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-sm text-muted">Belum ada data PKL.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5">{{ $pkls->links() }}</div>
@endsection
