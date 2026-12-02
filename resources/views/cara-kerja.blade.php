@extends('layouts.public')

@section('title', 'Cara Kerja — LANGKAH')

@section('content')
    <section class="border-b border-line bg-cream/60">
        <div class="mx-auto grid max-w-6xl gap-8 px-4 py-14 sm:px-6 lg:grid-cols-[1.15fr_0.85fr] lg:items-end lg:px-8 lg:py-20">
            <div>
                <h1 class="max-w-2xl text-[38px] font-bold leading-[1.1] tracking-tight sm:text-5xl">
                    Tujuh tahap, satu arah yang lebih jelas.
                </h1>
                <p class="mt-5 max-w-xl text-base leading-relaxed text-muted">
                    LANGKAH disusun mengikuti perjalanan siswa SMK: mengenali diri, menentukan pilihan,
                    membangun bukti kemampuan, lalu menyiapkan PKL dan karier. Kamu tidak harus menyelesaikannya sekaligus.
                </p>
            </div>
            <div class="border-t border-ink/15 pt-5 lg:border-l lg:border-t-0 lg:pl-8 lg:pt-0">
                <p class="text-sm leading-relaxed text-muted">
                    Mulai dari profil yang sederhana. Setiap data yang kamu isi akan membantu rekomendasi
                    berikutnya menjadi lebih relevan.
                </p>
                <a href="{{ auth()->check() ? route('dashboard') : route('register') }}" class="btn btn-primary mt-5">
                    {{ auth()->check() ? 'Buka dashboard' : 'Mulai sekarang' }}
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>
        </div>
    </section>

    <section class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8">
        <div class="grid gap-x-12 gap-y-0 md:grid-cols-2">
            @foreach ([
                ['title' => 'Buat profil', 'desc' => 'Isi nama, sekolah, kelas, dan NISN. Tambahkan minat, keahlian, serta tujuan karier agar LANGKAH mengenalmu lebih baik.'],
                ['title' => 'Kenali potensi', 'desc' => 'Lihat ringkasan minat dan kemampuanmu. Dashboard menunjukkan bagian yang sudah lengkap dan yang masih perlu diisi.'],
                ['title' => 'Pilih jurusan', 'desc' => 'Bandingkan jurusan berdasarkan kecocokan dengan profilmu. Simpan beberapa pilihan, lalu tentukan satu sebagai pilihan utama.'],
                ['title' => 'Kembangkan skill', 'desc' => 'Catat kemampuan yang sudah dimiliki beserta levelnya. Perbarui ketika kamu menyelesaikan proyek atau mempelajari hal baru.'],
                ['title' => 'Buat portofolio', 'desc' => 'Dokumentasikan karya nyata: masalah yang diselesaikan, teknologi yang dipakai, dan hasil yang dicapai.'],
                ['title' => 'Persiapkan PKL', 'desc' => 'Cari peluang PKL yang tersedia, baca persyaratan dan fasilitasnya, lalu daftar. Pantau status pendaftaran di halaman yang sama.'],
                ['title' => 'Siapkan karier', 'desc' => 'Pelajari jalur karier yang relevan dan skill yang perlu dilatih. Gunakan informasi ini untuk menyusun langkah belajar berikutnya.'],
            ] as $index => $step)
                <article class="border-t border-line py-7">
                    <div class="flex items-start gap-5">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md border border-line bg-surface text-xs font-bold">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <div>
                            <h2 class="text-base font-semibold">{{ $step['title'] }}</h2>
                            <p class="mt-2 text-sm leading-relaxed text-muted">{{ $step['desc'] }}</p>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <section class="border-y border-line bg-surface">
        <div class="mx-auto grid max-w-6xl gap-10 px-4 py-14 sm:px-6 lg:grid-cols-[1fr_1fr] lg:px-8">
            <div>
                <h2 class="max-w-md text-[28px] font-bold leading-tight tracking-tight sm:text-3xl">Yang LANGKAH tidak lakukan.</h2>
                <p class="mt-3 max-w-lg text-sm leading-relaxed text-muted">
                    Platform ini membantu menyusun informasi, bukan mengambil keputusan untukmu.
                </p>
            </div>
            <ul class="space-y-4 text-sm">
                @foreach ([
                    'Tidak menjanjikan pekerjaan atau penerimaan PKL.',
                    'Tidak menilai kemampuanmu hanya dari satu angka kecocokan.',
                    'Tidak membagikan profil dan karyamu ke pihak lain tanpa kebutuhan platform.',
                    'Tidak memaksa mengisi semua data sekaligus.',
                ] as $item)
                    <li class="flex gap-3 border-t border-line pt-4 text-muted">
                        <x-icon name="x" class="mt-0.5 h-4 w-4 shrink-0 text-ink" />
                        {{ $item }}
                    </li>
                @endforeach
            </ul>
        </div>
    </section>

    @auth
        @if (auth()->user()->role === 'siswa' && $recommendedMajor && $recommendedMajor->score > 0)
            <section class="mx-auto max-w-6xl px-4 py-12 sm:px-6 lg:px-8">
                <div class="flex flex-col gap-4 rounded-xl border border-line bg-yellow-soft px-6 py-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-warning">Rekomendasi saat ini</p>
                        <p class="mt-1 text-base font-semibold">{{ $recommendedMajor->major->nama_jurusan }}</p>
                        <p class="mt-1 text-sm text-muted">{{ $recommendedMajor->score }}% cocok dengan profilmu · {{ $recommendedMajor->major->bidang }}</p>
                    </div>
                    <a href="{{ route('majors.show', $recommendedMajor->major) }}" class="btn btn-outline shrink-0">Lihat detail</a>
                </div>
            </section>
        @endif
    @endauth

    <section class="mx-auto max-w-6xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="grid items-center gap-6 rounded-xl border border-line bg-cream px-6 py-9 sm:px-10 lg:grid-cols-[1.4fr_1fr]">
            <div>
                <h2 class="text-2xl font-bold tracking-tight sm:text-3xl">Siap memulai langkah pertama?</h2>
                <p class="mt-2 text-sm leading-relaxed text-muted">Buat akun siswa, lengkapi profil, lalu lihat rekomendasi yang muncul dari data yang kamu isi sendiri.</p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row lg:justify-end">
                @guest
                    <a href="{{ route('register') }}" class="btn btn-dark">Daftar sekarang</a>
                    <a href="{{ route('login') }}" class="btn btn-outline">Masuk</a>
                @else
                    <a href="{{ route('dashboard') }}" class="btn btn-dark">Buka dashboard</a>
                @endguest
            </div>
        </div>
    </section>
@endsection
