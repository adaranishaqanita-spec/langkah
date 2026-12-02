<?php

namespace Database\Seeders;

use App\Models\Career;
use Illuminate\Database\Seeder;

class CareerSeeder extends Seeder
{
    public function run(): void
    {
        $careers = [
            ['Frontend Developer', 'Teknologi Informasi', 'Membangun antarmuka aplikasi web yang cepat, aksesibel, dan nyaman digunakan. Bekerja dekat dengan desainer dan backend developer untuk menerjemahkan kebutuhan produk menjadi halaman yang berfungsi.', 'HTML, CSS, JavaScript, React, Aksesibilitas, Git'],
            ['Backend Developer', 'Teknologi Informasi', 'Merancang API, struktur data, dan logika server yang mendukung aplikasi. Bertanggung jawab pada performa, keamanan, dan keandalan layanan.', 'PHP, Laravel, Basis Data, API, Docker, Testing'],
            ['UI/UX Designer', 'Seni dan Kreatif', 'Meneliti kebutuhan pengguna lalu merancang alur dan tampilan produk digital. Menyeimbangkan kebutuhan bisnis, kemudahan penggunaan, dan kualitas visual.', 'Riset Pengguna, Wireframe, Figma, Prototyping, Design System, Komunikasi'],
            ['Network Engineer', 'Teknologi Informasi', 'Merencanakan, memasang, dan memelihara jaringan komputer organisasi. Menjaga konektivitas, keamanan, dan ketersediaan layanan jaringan.', 'Jaringan, Routing, Firewall, Linux, Troubleshooting, Dokumentasi'],
            ['Akuntan', 'Bisnis dan Manajemen', 'Menyusun dan memeriksa laporan keuangan, memastikan kepatuhan terhadap aturan perpajakan, serta membantu pengambilan keputusan berbasis data.', 'Akuntansi, Excel, Perpajakan, Ketelitian, Analisis Data, Etika'],
            ['Digital Marketing Specialist', 'Bisnis dan Manajemen', 'Merancang dan menjalankan kampanye pemasaran digital, mengelola konten, serta mengukur performa kanal digital berdasarkan data.', 'Copywriting, Media Sosial, Analitik, SEO, Desain Konten, Komunikasi'],
            ['Teknisi Otomotif', 'Teknologi Manufaktur', 'Melakukan diagnosis, perawatan, dan perbaikan kendaraan sesuai prosedur. Bekerja dengan alat ukur dan mengutamakan keselamatan kerja.', 'Mesin, Kelistrikan, Diagnostik, Alat Ukur, Keselamatan Kerja, Disiplin'],
            ['Administrasi Perkantoran', 'Bisnis dan Manajemen', 'Mengelola dokumen, jadwal, dan komunikasi kantor agar operasional berjalan rapi. Menjadi titik penghubung antara tim internal dan pihak eksternal.', 'Microsoft Office, Kearsipan, Komunikasi, Manajemen Waktu, Pelayanan, Ketelitian'],
        ];

        foreach ($careers as [$nama, $bidang, $deskripsi, $skill]) {
            Career::updateOrCreate(
                ['nama_karier' => $nama],
                ['bidang' => $bidang, 'deskripsi' => $deskripsi, 'skill' => $skill]
            );
        }
    }
}
