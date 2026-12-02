<?php

namespace Database\Seeders;

use App\Models\Pkl;
use Illuminate\Database\Seeder;

class PklSeeder extends Seeder
{
    public function run(): void
    {
        $pkls = [
            [
                'nama_perusahaan' => 'Nusantara Digital Studio',
                'posisi' => 'Frontend Developer Intern',
                'lokasi' => 'Yogyakarta',
                'periode' => 'Januari - April 2027',
                'deskripsi' => 'Membantu tim produk membangun antarmuka web untuk klien UMKM. Kamu akan bekerja dengan design system, mengerjakan komponen baru, dan belajar proses review kode.',
                'persyaratan' => "Siswa kelas XI atau XII jurusan RPL/DKV\nMenguasai dasar HTML, CSS, dan JavaScript\nMemiliki portofolio minimal satu proyek web\nBersedia bekerja hybrid 3 hari per minggu",
                'fasilitas' => 'Uang saku bulanan, mentor teknis, akses kelas internal, sertifikat magang',
                'kontak' => 'karier@nusantaradigital.test',
                'status' => 'tersedia',
            ],
            [
                'nama_perusahaan' => 'Rempah Nusantara',
                'posisi' => 'Social Media & Content Intern',
                'lokasi' => 'Bandung',
                'periode' => 'Februari - Mei 2027',
                'deskripsi' => 'Membantu merencanakan konten, memproduksi materi visual sederhana, dan menyusun laporan performa media sosial untuk produk makanan lokal.',
                'persyaratan' => "Siswa kelas XI jurusan DKV atau Manajemen Perkantoran\nTerbiasa menggunakan Canva atau Adobe\nAktif di media sosial dan memahami tren\nMampu menulis caption yang jelas",
                'fasilitas' => 'Uang saku, produk bulanan, pelatihan konten, sertifikat',
                'kontak' => 'magang@rempahnusantara.test',
                'status' => 'tersedia',
            ],
            [
                'nama_perusahaan' => 'Bank Mitra Daerah',
                'posisi' => 'Administrasi Keuangan Intern',
                'lokasi' => 'Semarang',
                'periode' => 'Januari - Maret 2027',
                'deskripsi' => 'Mendukung proses verifikasi dokumen nasabah, pengarsipan, dan rekap data harian di divisi operasional cabang.',
                'persyaratan' => "Siswa kelas XII jurusan Akuntansi atau MPBL\nTeliti dan mampu bekerja dengan tenggat\nMenguasai Microsoft Excel dasar\nBersedia bekerja di kantor cabang",
                'fasilitas' => 'Uang saku, bimbingan pembimbing lapangan, sertifikat, pengalaman perbankan',
                'kontak' => 'hrd@bankmitradaerah.test',
                'status' => 'tersedia',
            ],
            [
                'nama_perusahaan' => 'Karya Teknologi Mandiri',
                'posisi' => 'IT Support Intern',
                'lokasi' => 'Jakarta',
                'periode' => 'Maret - Juni 2027',
                'deskripsi' => 'Membantu tim IT menjaga perangkat kantor, menangani tiket kendala pengguna, dan mendokumentasikan solusi permasalahan teknis.',
                'persyaratan' => "Siswa jurusan TKJ\nMemahami dasar jaringan dan troubleshooting\nMampu berkomunikasi dengan pengguna\nBersedia bekerja di kantor",
                'fasilitas' => 'Uang saku, sertifikat, pelatihan perangkat, kesempatan direkrut',
                'kontak' => 'it@karyateknologi.test',
                'status' => 'tersedia',
            ],
            [
                'nama_perusahaan' => 'Studio Bentuk Rupa',
                'posisi' => 'Graphic Design Intern',
                'lokasi' => 'Yogyakarta',
                'periode' => 'Februari - Mei 2027',
                'deskripsi' => 'Mengerjakan materi promosi, aset media sosial, dan eksplorasi identitas visual untuk proyek klien studio.',
                'persyaratan' => "Siswa jurusan DKV\nMemiliki portofolio desain\nMenguasai Figma atau Adobe Illustrator\nMampu menerima masukan kreatif",
                'fasilitas' => 'Uang saku, akses studio, mentoring desain, sertifikat',
                'kontak' => 'studio@bentukrupa.test',
                'status' => 'tersedia',
            ],
            [
                'nama_perusahaan' => 'Bengkel Sinergi Motor',
                'posisi' => 'Teknisi Otomotif Intern',
                'lokasi' => 'Surabaya',
                'periode' => 'Januari - April 2027',
                'deskripsi' => 'Membantu proses perawatan berkala, pemeriksaan kelistrikan, dan pencatatan pekerjaan kendaraan bersama teknisi senior.',
                'persyaratan' => "Siswa jurusan Teknik Otomotif\nMemahami dasar mesin dan kelistrikan\nMengutamakan keselamatan kerja\nBersedia bekerja Senin sampai Sabtu",
                'fasilitas' => 'Uang saku, alat kerja, bimbingan teknisi senior, sertifikat',
                'kontak' => 'magang@sinergimotor.test',
                'status' => 'tersedia',
            ],
            [
                'nama_perusahaan' => 'Studio Kopi Lokal',
                'posisi' => 'Social Media Admin',
                'lokasi' => 'Bandung',
                'periode' => 'Februari - April 2027',
                'deskripsi' => 'Mengelola jadwal unggahan, membalas pesan pelanggan, dan membantu dokumentasi kegiatan kedai.',
                'persyaratan' => "Siswa kelas XI\nTerbiasa membuat konten pendek\nRamah dan teliti dalam komunikasi\nMampu bekerja pada akhir pekan",
                'fasilitas' => 'Uang saku, konsumsi, sertifikat',
                'kontak' => 'halo@studiokopilokal.test',
                'status' => 'ditutup',
            ],
            [
                'nama_perusahaan' => 'Sentra Data Analitik',
                'posisi' => 'Data Entry & Reporting Intern',
                'lokasi' => 'Jakarta',
                'periode' => 'April - Juli 2027',
                'deskripsi' => 'Memasukkan dan membersihkan data operasional, lalu menyusun rekap mingguan untuk tim analis.',
                'persyaratan' => "Siswa jurusan Akuntansi atau RPL\nTeliti dengan angka\nMenguasai spreadsheet\nMampu menjaga kerahasiaan data",
                'fasilitas' => 'Uang saku, pelatihan spreadsheet, sertifikat, suasana kerja fleksibel',
                'kontak' => 'rekrutmen@sentradata.test',
                'status' => 'tersedia',
            ],
        ];

        foreach ($pkls as $pkl) {
            Pkl::updateOrCreate(
                ['nama_perusahaan' => $pkl['nama_perusahaan'], 'posisi' => $pkl['posisi']],
                $pkl
            );
        }
    }
}
