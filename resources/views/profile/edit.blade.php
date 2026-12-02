@extends('layouts.app')

@section('title', 'Profil Saya — LANGKAH')
@section('heading', 'Profil saya')
@section('subheading', 'Data diri, sekolah, dan potensi')

@section('content')
    @php
        $profile = $user->profile;
    @endphp

    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="page-title">Profil siswa</h1>
            <p class="page-subtitle">Perbarui informasi agar rekomendasi jurusan, PKL, dan karier lebih sesuai denganmu.</p>
        </div>
        <span class="badge badge-neutral self-start sm:self-auto">{{ $user->completion() }}% lengkap</span>
    </div>

    <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-6 grid gap-5 lg:grid-cols-[1.5fr_1fr]">
        @csrf
        @method('PUT')

        <div class="space-y-5">
            <section class="card card-pad">
                <h2 class="text-sm font-semibold">Data diri</h2>
                <p class="mt-1 text-xs text-muted">Gunakan data yang sesuai dengan identitas sekolah.</p>

                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="name" class="label">Nama lengkap</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required class="input @error('name') input-error @enderror">
                        @error('name')<p class="error-text">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="email" class="label">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required class="input @error('email') input-error @enderror">
                        @error('email')<p class="error-text">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="nisn" class="label">NISN</label>
                        <input id="nisn" name="nisn" type="text" inputmode="numeric" value="{{ old('nisn', $user->nisn) }}" class="input @error('nisn') input-error @enderror">
                        @error('nisn')<p class="error-text">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="no_telepon" class="label">Nomor telepon</label>
                        <input id="no_telepon" name="no_telepon" type="text" inputmode="numeric" value="{{ old('no_telepon', $user->no_telepon) }}" class="input @error('no_telepon') input-error @enderror" placeholder="08xxxxxxxxxx">
                        @error('no_telepon')<p class="error-text">{{ $message }}</p>@enderror
                    </div>
                </div>
            </section>

            <section class="card card-pad">
                <h2 class="text-sm font-semibold">Data sekolah</h2>
                <div class="mt-5 grid gap-5 sm:grid-cols-3">
                    <div class="sm:col-span-2">
                        <label for="sekolah" class="label">Asal sekolah</label>
                        <input id="sekolah" name="sekolah" type="text" value="{{ old('sekolah', $user->sekolah) }}" required class="input @error('sekolah') input-error @enderror">
                        @error('sekolah')<p class="error-text">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="kelas" class="label">Kelas</label>
                        <select id="kelas" name="kelas" required class="input @error('kelas') input-error @enderror">
                            <option value="">Pilih</option>
                            @foreach (['X', 'XI', 'XII'] as $kelas)
                                <option value="{{ $kelas }}" @selected(old('kelas', $user->kelas) === $kelas)>{{ $kelas }}</option>
                            @endforeach
                        </select>
                        @error('kelas')<p class="error-text">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="tahun_masuk" class="label">Tahun masuk</label>
                        <input id="tahun_masuk" name="tahun_masuk" type="number" min="2000" max="{{ date('Y') + 1 }}" value="{{ old('tahun_masuk', $user->tahun_masuk) }}" class="input @error('tahun_masuk') input-error @enderror" placeholder="{{ date('Y') - 2 }}">
                        @error('tahun_masuk')<p class="error-text">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="label">Jurusan pilihan saat ini</label>
                        <div class="flex items-center justify-between gap-3 rounded-lg border border-line bg-paper px-3.5 py-2.5 text-sm">
                            <span class="text-muted">{{ $primaryMajor?->nama_jurusan ?? 'Belum memilih jurusan' }}</span>
                            <a href="{{ route('majors.index') }}" class="text-xs font-semibold text-ink hover:underline">Ubah</a>
                        </div>
                    </div>
                </div>
            </section>

            <section class="card card-pad">
                <h2 class="text-sm font-semibold">Potensi dan arah</h2>
                <p class="mt-1 text-xs text-muted">Jawab dengan jujur. Bagian ini dipakai untuk menghitung kecocokan jurusan dan PKL.</p>

                <div class="mt-5 space-y-5">
                    <div>
                        <label for="minat" class="label">Minat</label>
                        <textarea id="minat" name="minat" rows="3" class="input @error('minat') input-error @enderror" placeholder="Hal yang kamu suka pelajari atau kerjakan...">{{ old('minat', $profile?->minat) }}</textarea>
                        @error('minat')<p class="error-text">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="keahlian" class="label">Keahlian</label>
                        <textarea id="keahlian" name="keahlian" rows="3" class="input @error('keahlian') input-error @enderror" placeholder="Kemampuan yang sudah kamu miliki...">{{ old('keahlian', $profile?->keahlian) }}</textarea>
                        @error('keahlian')<p class="error-text">{{ $message }}</p>@enderror
                    </div>
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="gaya_belajar" class="label">Gaya belajar</label>
                            <select id="gaya_belajar" name="gaya_belajar" class="input @error('gaya_belajar') input-error @enderror">
                                <option value="">Pilih gaya belajar</option>
                                @foreach (['Visual', 'Auditori', 'Kinestetik', 'Membaca/Menulis'] as $gaya)
                                    <option value="{{ $gaya }}" @selected(old('gaya_belajar', $profile?->gaya_belajar) === $gaya)>{{ $gaya }}</option>
                                @endforeach
                            </select>
                            @error('gaya_belajar')<p class="error-text">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="tujuan_karier" class="label">Tujuan karier</label>
                            <input id="tujuan_karier" name="tujuan_karier" type="text" value="{{ old('tujuan_karier', $profile?->tujuan_karier) }}" class="input @error('tujuan_karier') input-error @enderror" placeholder="Contoh: frontend developer">
                            @error('tujuan_karier')<p class="error-text">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div>
                        <label for="bio" class="label">Bio singkat</label>
                        <textarea id="bio" name="bio" rows="3" maxlength="600" class="input @error('bio') input-error @enderror" placeholder="Ceritakan dirimu dalam 2–3 kalimat...">{{ old('bio', $profile?->bio) }}</textarea>
                        <p class="hint">Maksimal 600 karakter. Tampil pada ringkasan profil di dashboard.</p>
                        @error('bio')<p class="error-text">{{ $message }}</p>@enderror
                    </div>
                </div>
            </section>

            <div class="flex flex-col gap-3 sm:flex-row sm:justify-end">
                <a href="{{ route('dashboard') }}" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary">
                    Simpan perubahan
                    <x-icon name="check" class="h-4 w-4" />
                </button>
            </div>
        </div>

        <aside class="space-y-5">
            <section class="card card-pad">
                <h2 class="text-sm font-semibold">Foto profil</h2>
                <div class="mt-4 flex items-center gap-4">
                    @if ($profile?->foto)
                        <img id="foto-preview" src="{{ $profile->foto_url }}" alt="Foto {{ $user->name }}" class="h-16 w-16 rounded-lg object-cover">
                        <span id="foto-initial" class="avatar hidden h-16 w-16 text-xl">{{ mb_substr($user->name, 0, 1) }}</span>
                    @else
                        <img id="foto-preview" src="" alt="" class="hidden h-16 w-16 rounded-lg object-cover">
                        <span id="foto-initial" class="avatar h-16 w-16 text-xl">{{ mb_substr($user->name, 0, 1) }}</span>
                    @endif
                    <div class="min-w-0">
                        <label for="foto" class="btn btn-outline btn-sm cursor-pointer">
                            Pilih foto
                            <input id="foto" name="foto" type="file" accept="image/jpeg,image/png,image/webp" class="sr-only">
                        </label>
                        <p id="foto-hint" class="mt-2 break-all text-[11px] leading-relaxed text-muted">JPG, PNG, atau WEBP. Maksimal 5 MB.</p>
                    </div>
                </div>
                @error('foto')<p class="error-text">{{ $message }}</p>@enderror
                <button
                    type="submit"
                    formaction="{{ route('profile.photo') }}"
                    formenctype="multipart/form-data"
                    formnovalidate
                    class="btn btn-primary btn-block mt-4"
                >
                    Simpan foto
                    <x-icon name="check" class="h-4 w-4" />
                </button>
            </section>

            <section class="card card-pad">
                <h2 class="text-sm font-semibold">Ringkasan</h2>
                <dl class="mt-4 space-y-3 text-sm">
                    <div class="flex justify-between gap-3">
                        <dt class="text-muted">Kelengkapan</dt>
                        <dd class="font-semibold">{{ $user->completion() }}%</dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-muted">Skill tercatat</dt>
                        <dd class="font-semibold">{{ $user->skills->count() }}</dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-muted">Karya</dt>
                        <dd class="font-semibold">{{ $user->portfolios->count() }}</dd>
                    </div>
                    <div class="flex justify-between gap-3">
                        <dt class="text-muted">Jurusan disimpan</dt>
                        <dd class="font-semibold">{{ $user->majors->count() }}</dd>
                    </div>
                </dl>
            </section>

            <section class="rounded-[10px] border border-line bg-yellow-soft p-5">
                <p class="text-sm font-semibold">Kenapa data ini penting?</p>
                <p class="mt-2 text-sm leading-relaxed text-muted">
                    Rekomendasi dihitung dari minat, keahlian, dan skill yang kamu tulis.
                    Semakin lengkap, semakin jelas arah yang bisa dipertimbangkan.
                </p>
            </section>
        </aside>
    </form>

    <script>
        (function () {
            const input = document.getElementById('foto');
            const preview = document.getElementById('foto-preview');
            const initial = document.getElementById('foto-initial');
            const hint = document.getElementById('foto-hint');
            const maxBytes = 5 * 1024 * 1024;

            input?.addEventListener('change', () => {
                const file = input.files?.[0];
                if (!file) return;

                if (file.size > maxBytes) {
                    input.value = '';
                    if (preview) {
                        preview.src = '';
                        preview.classList.add('hidden');
                    }
                    initial?.classList.remove('hidden');
                    hint.textContent = 'Ukuran foto lebih dari 5 MB. Pilih file lain.';
                    hint.classList.add('text-danger');
                    return;
                }

                hint.classList.remove('text-danger');
                hint.textContent = file.name + ' · ' + Math.max(1, Math.round(file.size / 1024)) + ' KB';

                if (preview) {
                    preview.src = URL.createObjectURL(file);
                    preview.classList.remove('hidden');
                }
                initial?.classList.add('hidden');
            });
        })();
    </script>
@endsection
