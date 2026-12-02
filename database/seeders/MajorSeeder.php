<?php

namespace Database\Seeders;

use App\Models\Major;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MajorSeeder extends Seeder
{
    public function run(): void
    {
        $majors = [
            [
                'nama_jurusan' => 'Rekayasa Perangkat Lunak',
                'bidang' => 'Teknologi Informasi',
                'deskripsi' => 'Mempelajari cara merancang, membangun, dan memelihara perangkat lunak, mulai dari aplikasi web, mobile, hingga sistem informasi. Cocok untuk siswa yang senang memecahkan masalah secara logis dan membuat produk digital.',
                'skill' => 'Pemrograman, Logika, Basis Data, HTML, CSS, JavaScript, PHP, Problem Solving',
            ],
            [
                'nama_jurusan' => 'Teknik Jaringan Komputer dan Telekomunikasi',
                'bidang' => 'Teknologi Informasi',
                'deskripsi' => 'Fokus pada instalasi, konfigurasi, dan pemeliharaan jaringan komputer serta layanan telekomunikasi. Siswa belajar membangun jaringan yang aman dan stabil untuk kebutuhan organisasi.',
                'skill' => 'Jaringan, Mikrotik, Keamanan Siber, Linux, Troubleshooting, Komunikasi',
            ],
            [
                'nama_jurusan' => 'Desain Komunikasi Visual',
                'bidang' => 'Seni dan Kreatif',
                'deskripsi' => 'Menggabungkan seni, komunikasi, dan teknologi untuk menyampaikan pesan secara visual. Mencakup desain grafis, ilustrasi, fotografi, videografi, dan identitas merek.',
                'skill' => 'Desain Grafis, Ilustrasi, Fotografi, Videografi, Tipografi, Figma, Adobe',
            ],
            [
                'nama_jurusan' => 'Akuntansi dan Keuangan Lembaga',
                'bidang' => 'Bisnis dan Manajemen',
                'deskripsi' => 'Mempelajari pencatatan transaksi, penyusunan laporan keuangan, perpajakan, dan pengelolaan keuangan lembaga. Cocok untuk siswa yang teliti dan terstruktur.',
                'skill' => 'Akuntansi, Excel, Ketelitian, Perpajakan, Analisis Data, Komunikasi',
            ],
            [
                'nama_jurusan' => 'Manajemen Perkantoran dan Layanan Bisnis',
                'bidang' => 'Bisnis dan Manajemen',
                'deskripsi' => 'Menyiapkan siswa untuk mengelola administrasi, kearsipan, komunikasi bisnis, dan layanan pelanggan di lingkungan perkantoran modern.',
                'skill' => 'Administrasi, Kearsipan, Microsoft Office, Komunikasi, Pelayanan Pelanggan, Manajemen Waktu',
            ],
            [
                'nama_jurusan' => 'Teknik Otomotif',
                'bidang' => 'Teknologi Manufaktur',
                'deskripsi' => 'Membekali siswa dengan kemampuan perawatan dan perbaikan kendaraan, mulai dari mesin, kelistrikan, hingga sistem transmisi. Pembelajaran menekankan praktik langsung dan keselamatan kerja.',
                'skill' => 'Mesin, Kelistrikan, Perawatan Kendaraan, Alat Ukur, Keselamatan Kerja, Disiplin',
            ],
        ];

        foreach ($majors as $major) {
            Major::updateOrCreate(
                ['slug' => Str::slug($major['nama_jurusan'])],
                $major + ['slug' => Str::slug($major['nama_jurusan'])]
            );
        }
    }
}
