@extends('layouts.app')

@section('title', 'Data Jurusan — LANGKAH')
@section('heading', 'Data jurusan')
@section('subheading', 'Kelola informasi jurusan')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="page-title">Data jurusan</h1>
            <p class="page-subtitle">Jurusan dan daftar skill yang tampil pada halaman rekomendasi siswa.</p>
        </div>
        <a href="{{ route('admin.majors.create') }}" class="btn btn-primary shrink-0">Tambah jurusan</a>
    </div>

    <form method="GET" action="{{ route('admin.majors.index') }}" class="mt-6 flex flex-col gap-3 sm:flex-row">
        <div class="relative flex-1">
            <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" />
            <input type="search" name="q" value="{{ request('q') }}" class="input pl-10" placeholder="Cari nama jurusan">
        </div>
        <button type="submit" class="btn btn-dark">Cari</button>
        @if (request()->filled('q'))
            <a href="{{ route('admin.majors.index') }}" class="btn btn-ghost">Reset</a>
        @endif
    </form>

    <div class="card mt-6 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table min-w-[760px]">
                <thead>
                    <tr>
                        <th>Jurusan</th>
                        <th>Bidang</th>
                        <th>Skill</th>
                        <th class="text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($majors as $major)
                        <tr>
                            <td>
                                <p class="font-medium">{{ $major->nama_jurusan }}</p>
                                <p class="mt-1 max-w-md truncate text-xs text-muted">{{ $major->deskripsi }}</p>
                            </td>
                            <td class="text-sm text-muted">{{ $major->bidang }}</td>
                            <td class="text-sm text-muted">{{ count($major->skill_list) }} skill</td>
                            <td>
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.majors.edit', $major) }}" class="btn btn-outline btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.majors.destroy', $major) }}" onsubmit="return confirm('Hapus jurusan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-10 text-center text-sm text-muted">Belum ada data jurusan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5">{{ $majors->links() }}</div>
@endsection
