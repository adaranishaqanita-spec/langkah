<?php

namespace Database\Seeders;

use App\Models\Major;
use App\Models\Pkl;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@langkah.test'],
            [
                'name' => 'Adara Nisha Qanita',
                'username' => 'dara',
                'password' => 'password',
                'role' => 'admin',
                'sekolah' => 'SMK Negeri 1 ',
                'kelas' => '-',
            ]
        );

        $students = [
            [
                'name' => 'Aulia     ',
                'username' => 'aulia',
                'email' => 'siswa@langkah.test',
                'sekolah' => 'SMK Negeri 1 ',
                'kelas' => 'XI',
                'nisn' => '0051234567',
                'no_telepon' => '081234567890',
                'tahun_masuk' => 2024,
                'profile' => [
                    'minat' => 'Membuat aplikasi web, menulis catatan belajar, dan mengikuti komunitas desain.',
                    'keahlian' => 'HTML, CSS, JavaScript, Figma, menulis, public speaking.',
                    'gaya_belajar' => 'Visual',
                    'tujuan_karier' => 'Menjadi frontend developer yang membuat produk web mudah digunakan.',
                    'bio' => 'Siswa RPL yang sedang membangun portofolio web dan aktif di komunitas belajar sekolah.',
                ],
                'skills' => [['HTML', 4], ['CSS', 4], ['JavaScript', 3], ['Figma', 3], ['Menulis', 4]],
                'major' => 'Rekayasa Perangkat Lunak',
                'portfolios' => [
                    ['judul' => 'Website Profil Kelas', 'deskripsi' => 'Website sederhana untuk menampilkan struktur kelas, jadwal pelajaran, dan galeri kegiatan. Dibangun dengan HTML, CSS, dan JavaScript murni.', 'teknologi' => 'HTML, CSS, JavaScript', 'tahun' => 2026],
                    ['judul' => 'Redesign Aplikasi Kasir', 'deskripsi' => 'Latihan merancang ulang alur kasir untuk kedai kecil agar lebih cepat dipakai saat jam sibuk.', 'teknologi' => 'Figma, UI Design', 'tahun' => 2026],
                ],
            ],
            [
                'name' => 'asha',
                'username' => 'aysye',
                'email' => 'aen@langkah.test',
                'sekolah' => 'SMK Negeri 2 Bandung',
                'kelas' => 'XII',
                'nisn' => '0057654321',
                'no_telepon' => '081298765432',
                'tahun_masuk' => 2023,
                'profile' => [
                    'minat' => 'Jaringan komputer, keamanan sistem, dan eksperimen server rumahan.',
                    'keahlian' => 'Konfigurasi Mikrotik, Linux, troubleshooting jaringan.',
                    'gaya_belajar' => 'Kinestetik',
                    'tujuan_karier' => 'Bekerja sebagai network engineer dan mengambil sertifikasi jaringan.',
                    'bio' => 'Siswa TKJ yang suka membangun lab jaringan kecil di rumah.',
                ],
                'skills' => [['Mikrotik', 4], ['Linux', 3], ['Jaringan', 4], ['Troubleshooting', 3]],
                'major' => 'Teknik Jaringan Komputer dan Telekomunikasi',
                'portfolios' => [
                    ['judul' => 'Lab Jaringan Sekolah', 'deskripsi' => 'Dokumentasi perancangan jaringan lab sekolah dengan pembagian VLAN dan pembatasan akses.', 'teknologi' => 'Mikrotik, Winbox', 'tahun' => 2026],
                ],
            ],
            [
                'name' => 'Sinta Maharani',
                'username' => 'sinta',
                'email' => 'sinta@langkah.test',
                'sekolah' => 'SMK Negeri 3 Semarang',
                'kelas' => 'XI',
                'nisn' => '0051122334',
                'no_telepon' => '081377788899',
                'tahun_masuk' => 2024,
                'profile' => [
                    'minat' => 'Desain grafis, fotografi, dan membuat konten untuk media sosial.',
                    'keahlian' => 'Canva, Adobe Illustrator, fotografi produk, copywriting.',
                    'gaya_belajar' => 'Visual',
                    'tujuan_karier' => 'Bekerja di studio kreatif sebagai desainer visual.',
                    'bio' => 'Siswa DKV yang senang mendokumentasikan kegiatan sekolah lewat foto dan video.',
                ],
                'skills' => [['Desain Grafis', 4], ['Fotografi', 4], ['Illustrator', 3], ['Copywriting', 3]],
                'major' => 'Desain Komunikasi Visual',
                'portfolios' => [
                    ['judul' => 'Identitas Visual Koperasi Sekolah', 'deskripsi' => 'Proyek sekolah merancang logo, kartu anggota, dan materi promosi koperasi siswa.', 'teknologi' => 'Illustrator, Figma', 'tahun' => 2026],
                    ['judul' => 'Seri Foto Produk UMKM', 'deskripsi' => 'Foto produk untuk UMKM keripik lokal, digunakan pada katalog dan media sosial.', 'teknologi' => 'Fotografi, Lightroom', 'tahun' => 2025],
                ],
            ],
        ];

        foreach ($students as $data) {
            $user = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'username' => $data['username'],
                    'password' => 'password',
                    'role' => 'siswa',
                    'sekolah' => $data['sekolah'],
                    'kelas' => $data['kelas'],
                    'nisn' => $data['nisn'],
                    'no_telepon' => $data['no_telepon'],
                    'tahun_masuk' => $data['tahun_masuk'],
                ]
            );

            $user->profile()->updateOrCreate(['user_id' => $user->id], $data['profile']);

            $user->skills()->delete();
            foreach ($data['skills'] as [$name, $level]) {
                $user->skills()->create(['nama_skill' => $name, 'level' => $level]);
            }

            $user->portfolios()->delete();
            foreach ($data['portfolios'] as $portfolio) {
                $user->portfolios()->create($portfolio);
            }

            $major = Major::where('nama_jurusan', $data['major'])->first();
            if ($major) {
                $user->majors()->sync([$major->id => ['is_primary' => true]]);
            }
        }

        $aulia = User::where('username', 'aulia')->first();
        $pkl = Pkl::where('nama_perusahaan', 'Nusantara Digital Studio')->first();
        if ($aulia && $pkl) {
            $aulia->registrations()->updateOrCreate(
                ['pkl_id' => $pkl->id],
                ['status' => 'diterima', 'tanggal_daftar' => now()->subDays(12)->toDateString()]
            );
        }
    }
}
