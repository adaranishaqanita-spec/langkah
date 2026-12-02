@extends('layouts.app')

@section('title', 'Data Siswa — LANGKAH')
@section('heading', 'Data siswa')
@section('subheading', 'Akun dan perkembangan siswa')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="page-title">Data siswa</h1>
            <p class="page-subtitle">Lihat akun siswa, asal sekolah, jurusan pilihan, dan kelengkapan profilnya.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.students.index') }}" class="mt-6 flex flex-col gap-3 sm:flex-row">
        <div class="relative flex-1">
            <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-muted" />
            <input type="search" name="q" value="{{ request('q') }}" class="input pl-10" placeholder="Cari nama, username, atau sekolah">
        </div>
        <button type="submit" class="btn btn-dark">Cari</button>
        @if (request()->filled('q'))
            <a href="{{ route('admin.students.index') }}" class="btn btn-ghost">Reset</a>
        @endif
    </form>

    <div class="card mt-6 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="table min-w-[820px]">
                <thead>
                    <tr>
                        <th>Siswa</th>
                        <th>Sekolah & kelas</th>
                        <th>Jurusan pilihan</th>
                        <th>Skill</th>
                        <th>Karya</th>
                        <th>Kelengkapan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($students as $student)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <span class="avatar h-8 w-8 text-xs">{{ mb_substr($student->name, 0, 1) }}</span>
                                    <div>
                                        <p class="font-medium">{{ $student->name }}</p>
                                        <p class="text-xs text-muted">{{ '@'.$student->username }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <p class="text-sm">{{ $student->sekolah ?: '—' }}</p>
                                <p class="text-xs text-muted">Kelas {{ $student->kelas ?: '—' }}</p>
                            </td>
                            <td class="text-sm">{{ $student->primaryMajor()?->nama_jurusan ?? '—' }}</td>
                            <td class="text-sm">{{ $student->skills->count() }}</td>
                            <td class="text-sm">{{ $student->portfolios->count() }}</td>
                            <td>
                                <div class="flex items-center gap-2">
                                    <div class="progress w-16"><span style="width: {{ $student->completion() }}%"></span></div>
                                    <span class="text-xs text-muted">{{ $student->completion() }}%</span>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-sm text-muted">Tidak ada siswa yang cocok dengan pencarian.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5">
        {{ $students->links() }}
    </div>
@endsection
