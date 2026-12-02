@extends('layouts.public')

@section('title', 'LANGKAH — Langkah Awal Menuju Masa Depan')

@section('content')
    {{-- Hero --}}
    <section class="relative overflow-hidden border-b border-line">
        <div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
            <svg class="absolute left-[5%] top-12 h-4 w-4 text-yellow-deep dark:text-yellow-deep/70" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M8 2.5v11M2.5 8h11" />
            </svg>
            <span class="absolute left-[34%] top-9 hidden h-2 w-2 rounded-full bg-yellow-deep/80 dark:bg-yellow-deep/60 sm:block"></span>
            <span class="absolute left-[53%] top-28 hidden h-2.5 w-2.5 rounded-full bg-ink/20 dark:bg-ink/15 sm:block"></span>
            <span class="absolute bottom-20 left-[7%] h-6 w-6 rotate-12 rounded-sm border border-yellow-deep/60 dark:border-yellow-deep/30"></span>
            <span class="absolute bottom-10 left-[41%] hidden h-2 w-2 rounded-full bg-yellow-deep/70 dark:bg-yellow-deep/50 lg:block"></span>
            <svg class="absolute right-[3%] top-[9%] hidden h-5 w-5 text-ink/20 dark:text-ink/15 lg:block" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5">
                <path d="M10 3v14M3 10h14" />
            </svg>
            <span class="absolute right-[6%] bottom-[16%] hidden h-8 w-8 rounded-full border border-ink/20 dark:border-ink/10 lg:block"></span>
        </div>

        <div class="relative mx-auto grid max-w-6xl items-center gap-12 px-4 py-14 sm:px-6 lg:grid-cols-[1.04fr_0.96fr] lg:gap-16 lg:px-8 lg:py-20">
            <div>
                <h1 class="max-w-xl text-[40px] font-bold leading-[1.08] tracking-tight text-ink sm:text-5xl lg:text-[56px]">
                    Temukan Langkahmu,
                    <span class="relative inline-block">
                        Siapkan Masa Depanmu.
                        <span class="absolute inset-x-0 bottom-1 -z-10 h-3 bg-yellow/70" aria-hidden="true"></span>
                    </span>
                </h1>
                <p class="mt-6 max-w-lg text-base leading-relaxed text-muted">
                    LANGKAH membantu siswa SMK mengenali minat dan kemampuan, memilih jurusan,
                    mengembangkan skill, menyiapkan portofolio, hingga menemukan peluang PKL dan karier
                    dalam satu alur yang jelas.
                </p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    @auth
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="btn btn-primary">
                            Lanjutkan perjalanan
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-primary">
                            Mulai sekarang
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                    @endauth
                    <a href="{{ route('how-it-works') }}" class="btn btn-outline">Lihat cara kerja</a>
                </div>
                <p class="mt-5 text-sm text-muted">Gratis untuk siswa SMK. Tanpa biaya, tanpa iklan.</p>
            </div>

            <div class="card p-2.5">
                <img
                    src="{{ asset('images/hero-students.jpg') }}"
                    alt="Siswa SMK berdiskusi mengerjakan proyek bersama di laptop"
                    class="h-[280px] w-full rounded-lg object-cover sm:h-[340px]"
                    width="1600" height="1067" fetchpriority="high"
                >
                <div class="px-2 pb-1 pt-4">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold text-ink">Perjalanan siswa</p>
                            <p class="mt-0.5 text-xs text-muted">Empat langkah, satu arah yang lebih jelas.</p>
                        </div>
                        <span class="badge badge-yellow">Terarah</span>
                    </div>
                    <ol class="mt-4 grid grid-cols-3 gap-2 text-xs">
                        <li>
                            <p class="font-semibold text-ink">01. Kenali diri</p>
                            <p class="mt-1 text-muted">Minat & kemampuan</p>
                        </li>
                        <li class="border-l border-line pl-3">
                            <p class="font-semibold text-ink">02. Pilih arah</p>
                            <p class="mt-1 text-muted">Jurusan & karier</p>
                        </li>
                        <li class="border-l border-line pl-3">
                            <p class="font-semibold text-ink">03. Siap PKL</p>
                            <p class="mt-1 text-muted">Skill & portofolio</p>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    {{-- Makna LANGKAH --}}
    <section class="border-b border-line bg-surface">
        <div class="mx-auto max-w-6xl px-4 py-14 sm:px-6 lg:px-8 lg:py-16">
            <div class="max-w-2xl">
                <p class="section-label">Makna nama</p>
                <h2 class="mt-3 text-[28px] font-bold leading-tight tracking-tight text-ink sm:text-4xl">Setiap huruf membawa arah.</h2>
                <p class="mt-3 text-sm leading-relaxed text-muted">LANGKAH bukan sekadar nama, tetapi nilai yang kami pegang dalam mendampingi siswa.</p>
            </div>

            <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['syllable' => 'LA', 'word' => 'Tulada', 'meaning' => 'Menjadi teladan lewat sikap dan karya.'],
                    ['syllable' => 'NG', 'word' => 'Mangun', 'meaning' => 'Membangun semangat dan kepercayaan diri.'],
                    ['syllable' => 'KA', 'word' => 'Karsa', 'meaning' => 'Menumbuhkan kemauan untuk terus maju.'],
                    ['syllable' => 'H', 'word' => 'Handayani', 'meaning' => 'Memberi dukungan untuk melangkah mandiri.'],
                ] as $item)
                    <div class="rounded-[10px] border border-line bg-paper p-5">
                        <p class="text-xs font-bold tracking-[0.14em] text-warning dark:text-yellow">{{ $item['syllable'] }}</p>
                        <p class="mt-2 text-lg font-semibold text-ink">{{ $item['word'] }}</p>
                        <p class="mt-2 text-sm leading-relaxed text-muted">{{ $item['meaning'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Angka nyata platform --}}
    <section class="border-b border-line bg-surface">
        <div class="mx-auto grid max-w-6xl grid-cols-2 divide-x divide-line px-4 sm:px-6 lg:grid-cols-4 lg:px-8">
            @foreach ([
                ['icon' => 'book', 'value' => $counts['jurusan'], 'label' => 'Jurusan terkurasi'],
                ['icon' => 'briefcase', 'value' => $counts['pkl'], 'label' => 'Peluang PKL tersedia'],
                ['icon' => 'chart', 'value' => $counts['karier'], 'label' => 'Jalur karier'],
                ['icon' => 'users', 'value' => $counts['siswa'], 'label' => 'Siswa bergabung'],
            ] as $item)
                <div class="flex items-center gap-3 py-5 pl-4 first:pl-0 sm:pl-6">
                    <x-icon :name="$item['icon']" class="h-[18px] w-[18px] text-muted" />
                    <div>
                        <p class="text-lg font-bold leading-none text-ink">{{ $item['value'] }}</p>
                        <p class="mt-1 text-xs text-muted">{{ $item['label'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Fitur --}}
    <section id="fitur" class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
        <div class="grid gap-6 lg:grid-cols-[0.9fr_1.1fr] lg:items-end">
            <h2 class="max-w-md text-[30px] font-bold leading-tight tracking-tight sm:text-4xl">
                Semua yang kamu butuhkan, dalam satu alur.
            </h2>
            <p class="max-w-lg text-sm leading-relaxed text-muted lg:justify-self-end">
                Tidak perlu berpindah-pindah tempat untuk mencari informasi jurusan, mencatat skill,
                atau menyiapkan PKL. Setiap bagian saling terhubung dan mengikuti perkembanganmu.
            </p>
        </div>

        <div class="mt-10 grid gap-x-8 gap-y-0 border-t border-line sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['icon' => 'user', 'title' => 'Kenali diri', 'desc' => 'Pahami minat, keahlian, gaya belajar, dan arah karier yang ingin dituju.'],
                ['icon' => 'academic-cap', 'title' => 'Pilih jurusan', 'desc' => 'Bandingkan jurusan berdasarkan kecocokan dengan profilmu, bukan sekadar tren.'],
                ['icon' => 'bolt', 'title' => 'Kembangkan skill', 'desc' => 'Catat kemampuan yang sudah dimiliki dan lihat perkembangannya dari waktu ke waktu.'],
                ['icon' => 'folder', 'title' => 'Bangun portofolio', 'desc' => 'Simpan karya nyata sebagai bukti kemampuan saat melamar PKL atau kerja.'],
                ['icon' => 'briefcase', 'title' => 'Cari PKL', 'desc' => 'Temukan tempat PKL yang relevan, baca persyaratannya, lalu daftar langsung.'],
                ['icon' => 'chart', 'title' => 'Siapkan karier', 'desc' => 'Lihat jalur karier dan skill yang perlu dipelajari sebelum lulus.'],
                ['icon' => 'shield', 'title' => 'Data terjaga', 'desc' => 'Profil dan karyamu hanya dapat diakses oleh akun yang berhak.'],
                ['icon' => 'check-circle', 'title' => 'Progres terlihat', 'desc' => 'Dashboard menunjukkan langkah yang sudah selesai dan yang perlu dilanjutkan.'],
            ] as $feature)
                <div class="border-b border-line py-6">
                    <x-icon :name="$feature['icon']" class="h-4 w-4 text-muted" />
                    <h3 class="mt-4 text-sm font-semibold text-ink">{{ $feature['title'] }}</h3>
                    <p class="mt-2 text-sm leading-relaxed text-muted">{{ $feature['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Mengenal diri --}}
    <section class="border-y border-line bg-cream/60">
        <div class="mx-auto grid max-w-6xl gap-12 px-4 py-16 sm:px-6 lg:grid-cols-2 lg:items-center lg:px-8 lg:py-20">
            <div class="order-2 lg:order-1">
                <p class="mb-3 text-xs text-muted">Contoh tampilan dashboard siswa</p>
                <div class="card card-pad max-w-md">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold">Kelengkapan profil</p>
                            <p class="mt-1 text-xs text-muted">Data yang kamu isi dipakai untuk rekomendasi.</p>
                        </div>
                        <span class="text-sm font-bold text-ink">72%</span>
                    </div>
                    <div class="progress mt-4"><span style="width: 72%"></span></div>

                    <div class="mt-6 space-y-3 text-sm">
                        @foreach ([
                            ['label' => 'Minat dan keahlian', 'status' => 'Selesai'],
                            ['label' => 'Pilihan jurusan', 'status' => 'Selesai'],
                            ['label' => 'Skill yang dikuasai', 'status' => '3 dari 5'],
                            ['label' => 'Portofolio karya', 'status' => 'Perlu dilengkapi'],
                        ] as $row)
                            <div class="flex items-center justify-between gap-3 border-b border-line-soft pb-3 last:border-0 last:pb-0">
                                <span class="text-muted">{{ $row['label'] }}</span>
                                <span class="text-xs font-medium {{ $row['status'] === 'Perlu dilengkapi' ? 'text-warning' : 'text-ink' }}">{{ $row['status'] }}</span>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-6 rounded-lg bg-yellow-soft px-4 py-3">
                        <p class="text-xs font-semibold text-warning">Rekomendasi jurusan</p>
                        <p class="mt-1 text-sm font-semibold text-ink">Rekayasa Perangkat Lunak</p>
                        <p class="mt-1 text-xs text-muted">Cocok dengan minat web, logika, dan karya digitalmu.</p>
                    </div>
                </div>
            </div>

            <div class="order-1 lg:order-2">
                <h2 class="max-w-md text-[30px] font-bold leading-tight tracking-tight sm:text-4xl">
                    Pilihan yang baik dimulai dari mengenal dirimu.
                </h2>
                <p class="mt-4 max-w-lg text-sm leading-relaxed text-muted">
                    Sebelum memilih jurusan atau melamar PKL, kamu perlu tahu apa yang benar-benar
                    diminati dan kemampuan yang sudah dimiliki. LANGKAH membantumu melihatnya dengan jujur.
                </p>

                <ul class="mt-7 space-y-4">
                    @foreach ([
                        ['title' => 'Minat yang terpetakan', 'desc' => 'Tulis bidang yang membuatmu penasaran, lalu lihat jurusan yang relevan.'],
                        ['title' => 'Skill yang terukur', 'desc' => 'Setiap kemampuan punya level, sehingga progresmu terlihat nyata.'],
                        ['title' => 'Rekomendasi yang dapat dijelaskan', 'desc' => 'Kecocokan dihitung dari data profilmu, bukan tebakan acak.'],
                        ['title' => 'Keputusan tetap milikmu', 'desc' => 'Rekomendasi membantu mempertimbangkan, bukan menggantikan pilihanmu.'],
                    ] as $point)
                        <li class="flex gap-3">
                            <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full border border-ink/15 text-ink">
                                <x-icon name="check" class="h-3 w-3" />
                            </span>
                            <div>
                                <p class="text-sm font-semibold text-ink">{{ $point['title'] }}</p>
                                <p class="mt-1 text-sm leading-relaxed text-muted">{{ $point['desc'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>

                <a href="{{ route('how-it-works') }}" class="btn btn-outline mt-8">
                    Pelajari alurnya
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>
        </div>
    </section>

    {{-- Kutipan dan prinsip --}}
    <section class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
        <div class="grid gap-10 lg:grid-cols-[1.3fr_1fr] lg:gap-16">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-muted">Prinsip LANGKAH</p>
                <blockquote class="mt-4 max-w-2xl text-2xl font-medium leading-snug tracking-tight text-ink sm:text-[28px]">
                    “Setiap langkah kecil yang terarah lebih berguna daripada rencana besar yang tidak pernah dimulai.”
                </blockquote>
                <p class="mt-5 text-sm text-muted">Tim LANGKAH — ruang belajar untuk siswa SMK.</p>
            </div>
            <div class="grid grid-cols-3 gap-4 self-end border-t border-line pt-6">
                @foreach ([
                    [$counts['jurusan'], 'jurusan'],
                    [$counts['pkl'], 'peluang PKL'],
                    [$counts['karier'], 'jalur karier'],
                ] as [$value, $label])
                    <div>
                        <p class="text-2xl font-bold tracking-tight text-ink">{{ $value }}</p>
                        <p class="mt-1 text-xs leading-relaxed text-muted">{{ $label }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Portofolio --}}
    <section class="border-y border-line bg-surface">
        <div class="mx-auto grid max-w-6xl gap-12 px-4 py-16 sm:px-6 lg:grid-cols-[1fr_1.05fr] lg:items-center lg:px-8 lg:py-20">
            <div>
                <h2 class="max-w-md text-[30px] font-bold leading-tight tracking-tight sm:text-4xl">
                    Belajar yang menghasilkan bukti nyata.
                </h2>
                <p class="mt-4 max-w-lg text-sm leading-relaxed text-muted">
                    Nilai dan catatan penting, tetapi karya menunjukkan apa yang benar-benar bisa kamu lakukan.
                    Simpan proyek, teknologi yang dipakai, dan tahun pengerjaannya dalam satu portofolio.
                </p>

                <ol class="mt-8 space-y-5">
                    @foreach ([
                        ['title' => 'Kerjakan proyek nyata', 'desc' => 'Mulai dari tugas sekolah, lomba, atau kebutuhan di sekitarmu.'],
                        ['title' => 'Dokumentasikan prosesnya', 'desc' => 'Tulis masalah, pendekatan, dan hasil agar karya mudah dipahami.'],
                        ['title' => 'Bagikan saat dibutuhkan', 'desc' => 'Gunakan portofolio ketika mendaftar PKL atau memperkenalkan diri.'],
                    ] as $index => $step)
                        <li class="flex gap-4">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-md border border-line text-xs font-bold text-ink">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</span>
                            <div>
                                <p class="text-sm font-semibold text-ink">{{ $step['title'] }}</p>
                                <p class="mt-1 text-sm leading-relaxed text-muted">{{ $step['desc'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>

            <div>
                <div class="card overflow-hidden">
                    <img
                        src="{{ asset('images/portfolio-work.jpg') }}"
                        alt="Siswa SMK mengerjakan proyek digital bersama di depan komputer"
                        class="h-[260px] w-full object-cover sm:h-[320px]"
                        width="1400" height="933" loading="lazy"
                    >
                    <div class="flex items-center justify-between gap-4 border-t border-line p-4">
                        <div>
                            <p class="text-sm font-semibold">{{ $showcase->first()?->judul ?? 'Website Profil Kelas' }}</p>
                            <p class="mt-1 text-xs text-muted">
                                {{ $showcase->first()?->user?->name ?? 'Aulia Rahmawati' }}
                                @if ($showcase->first()?->teknologi)
                                    · {{ $showcase->first()->teknologi }}
                                @endif
                            </p>
                        </div>
                        <span class="badge badge-neutral">Portofolio</span>
                    </div>
                </div>
                <p class="mt-3 text-xs text-muted">Contoh karya yang tersimpan di portofolio siswa LANGKAH.</p>
            </div>
        </div>
    </section>

    {{-- PKL --}}
    <section id="pkl" class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
        <div class="grid gap-10 lg:grid-cols-[0.95fr_1.05fr] lg:gap-16">
            <div>
                <h2 class="max-w-md text-[30px] font-bold leading-tight tracking-tight sm:text-4xl">
                    Temukan PKL yang relevan. Persiapan karier dengan tenang.
                </h2>
                <p class="mt-4 max-w-lg text-sm leading-relaxed text-muted">
                    Lihat peluang PKL yang tersedia, pahami persyaratan dan fasilitasnya,
                    lalu daftar dari satu tempat. Kamu juga bisa memantau status pendaftaran.
                </p>
                <ul class="mt-7 space-y-3 text-sm text-muted">
                    <li class="flex items-center gap-3"><x-icon name="check" class="h-4 w-4 text-ink" /> Informasi posisi dan lokasi yang jelas</li>
                    <li class="flex items-center gap-3"><x-icon name="check" class="h-4 w-4 text-ink" /> Persyaratan dan fasilitas sebelum mendaftar</li>
                    <li class="flex items-center gap-3"><x-icon name="check" class="h-4 w-4 text-ink" /> Status pendaftaran dapat dipantau</li>
                </ul>
                <a href="{{ auth()->check() ? route('pkls.index') : route('register') }}" class="btn btn-primary mt-8">
                    {{ auth()->check() ? 'Lihat semua PKL' : 'Mulai cari PKL' }}
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>

            <div class="divide-y divide-line border-y border-line">
                @forelse ($featuredPkl as $pkl)
                    <a href="{{ auth()->check() ? route('pkls.show', $pkl) : route('register') }}" class="group flex items-start justify-between gap-5 py-5">
                        <div>
                            <p class="text-sm font-semibold text-ink group-hover:underline">{{ $pkl->posisi }}</p>
                            <p class="mt-1 text-sm text-muted">{{ $pkl->nama_perusahaan }}</p>
                            <p class="mt-2 flex items-center gap-1.5 text-xs text-muted">
                                <x-icon name="map-pin" class="h-3.5 w-3.5" />
                                {{ $pkl->lokasi }} · {{ $pkl->periode }}
                            </p>
                        </div>
                        <div class="flex shrink-0 flex-col items-end gap-2">
                            <span class="badge badge-green">Tersedia</span>
                            <x-icon name="arrow-up-right" class="h-4 w-4 text-muted" />
                        </div>
                    </a>
                @empty
                    <p class="py-6 text-sm text-muted">Belum ada peluang PKL yang dipublikasikan.</p>
                @endforelse
                <div class="flex items-center justify-between gap-4 py-4 text-xs text-muted">
                    <span>Diperbarui dari data PKL LANGKAH</span>
                    <a href="{{ auth()->check() ? route('pkls.index') : route('register') }}" class="font-semibold text-ink hover:underline">Semua peluang</a>
                </div>
            </div>
        </div>
    </section>

    {{-- Cara kerja singkat --}}
    <section id="tentang" class="border-y border-line bg-cream/60">
        <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
            <div class="max-w-xl">
                <h2 class="text-[30px] font-bold leading-tight tracking-tight sm:text-4xl">Mulai dari satu langkah sederhana.</h2>
                <p class="mt-3 text-sm leading-relaxed text-muted">Empat tahap awal, lalu lanjutkan sesuai ritmemu. Tidak harus selesai dalam satu hari.</p>
            </div>

            <div class="mt-10 grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['title' => 'Buat profil', 'desc' => 'Isi data sekolah, minat, dan kemampuan awalmu.'],
                    ['title' => 'Kenali potensi', 'desc' => 'Lihat gambaran jurusan dan karier yang relevan.'],
                    ['title' => 'Kembangkan skill', 'desc' => 'Tambahkan kemampuan dan dokumentasikan karya.'],
                    ['title' => 'Persiapkan PKL', 'desc' => 'Cari peluang, daftar, dan pantau statusnya.'],
                ] as $index => $step)
                    <div class="border-t border-ink/20 pt-5">
                        <p class="text-xs font-bold text-muted">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</p>
                        <h3 class="mt-6 text-base font-semibold">{{ $step['title'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-muted">{{ $step['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA --}}
    <section class="mx-auto max-w-6xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
        <div class="relative grid items-center gap-8 overflow-hidden rounded-xl border border-line bg-yellow-soft px-6 py-10 sm:px-10 lg:grid-cols-[1.4fr_1fr]">
            <div class="pointer-events-none absolute inset-0" aria-hidden="true">
                <span class="absolute right-10 top-7 h-2.5 w-2.5 rounded-full bg-yellow-deep/80 dark:bg-yellow-deep/50"></span>
                <span class="absolute bottom-8 right-[38%] hidden h-2 w-2 rounded-full bg-ink/20 dark:bg-ink/15 sm:block"></span>
                <svg class="absolute left-[46%] top-6 hidden h-4 w-4 text-yellow-deep dark:text-yellow-deep/50 md:block" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5">
                    <path d="M8 2.5v11M2.5 8h11" />
                </svg>
                <span class="absolute bottom-6 left-8 h-5 w-5 rotate-12 rounded-sm border border-yellow-deep/60 dark:border-yellow-deep/35"></span>
            </div>

            <div class="relative">
                <h2 class="max-w-xl text-[28px] font-bold leading-tight tracking-tight sm:text-4xl">Masa depan tidak perlu langsung jelas. Mulai saja dari langkah pertama.</h2>
                <p class="mt-3 max-w-xl text-sm leading-relaxed text-muted">Buat akun, lengkapi profil, dan biarkan LANGKAH membantumu menyusun arah yang lebih terarah.</p>
            </div>
            <div class="relative flex flex-col gap-3 sm:flex-row lg:justify-end">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-dark">Buka dashboard <x-icon name="arrow-right" class="h-4 w-4" /></a>
                @else
                    <a href="{{ route('register') }}" class="btn btn-dark">Daftar sekarang <x-icon name="arrow-right" class="h-4 w-4" /></a>
                    <a href="{{ route('login') }}" class="btn btn-outline">Masuk</a>
                @endauth
            </div>
        </div>
    </section>
@endsection
