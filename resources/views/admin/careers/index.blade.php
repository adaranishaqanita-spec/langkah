@extends('layouts.app')

@section('title', 'Data Karier — LANGKAH')
@section('heading', 'Data karier')
@section('subheading', 'Kelola informasi jalur karier')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="page-title">Data karier</h1>
            <p class="page-subtitle">Informasi peran, bidang, deskripsi, dan skill yang perlu disiapkan siswa.</p>
        </div>
        <a href="{{ route('admin.careers.create') }}" class="btn btn-primary shrink-0">Tambah karier</a>
    </div>

    <form method="GET" action="{{ route('admin.careers.index') }}" class="mt-6 flex flex-col gap-3 sm:flex-row">
        <div class="relative flex-1">
            <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" />
            <input type="search" name="q" value="{{ request('q') }}" class="input pl-10" placeholder="Cari nama karier">
        </div>
        <button type="submit" class="btn btn-dark">Cari</button>
        @if (request()->filled('q'))
            <a href="{{ route('admin.careers.index') }}" class="btn btn-ghost">Reset</a>
        @endif
    </form>

    <div class="card mt-6 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table min-w-[760px]">
                <thead>
                    <tr>
                        <th>Nama karier</th>
                        <th>Bidang</th>
                        <th>Skill</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($careers as $career)
                        <tr>
                            <td>
                                <p class="font-medium">{{ $career->nama_karier }}</p>
                                <p class="mt-1 max-w-md truncate text-xs text-muted">{{ $career->deskripsi }}</p>
                            </td>
                            <td class="text-sm text-muted">{{ $career->bidang }}</td>
                            <td class="text-sm text-muted">{{ count($career->skillList()) }} skill</td>
                            <td>
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.careers.edit', $career) }}" class="btn btn-outline btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.careers.destroy', $career) }}" onsubmit="return confirm('Hapus data karier ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-10 text-center text-sm text-muted">Belum ada data karier.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5">{{ $careers->links() }}</div>
@endsection
