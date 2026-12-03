<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['judul' => 'Kegiatan 1', 'kategori' => 'Kegiatan', 'isi' => 'Deskripsi Kegiatan 1 di PKBM Global Lentera Kasih. Ubah judul dan isi berita ini melalui menu Artikel di halaman admin.', 'gambar' => 'images/kegiatan-cabin-bnn-foto-bersama.jpeg', 'status' => 'terbit', 'tanggal' => '2026-11-12'],
            ['judul' => 'Kegiatan 2', 'kategori' => 'Kegiatan', 'isi' => 'Deskripsi Kegiatan 2 di PKBM Global Lentera Kasih. Ubah judul dan isi berita ini melalui menu Artikel di halaman admin.', 'gambar' => 'images/kegiatan-kunjungan-supermarket.jpeg', 'status' => 'terbit', 'tanggal' => '2026-11-10'],
            ['judul' => 'Kegiatan 3', 'kategori' => 'Kegiatan', 'isi' => 'Deskripsi Kegiatan 3 di PKBM Global Lentera Kasih. Ubah judul dan isi berita ini melalui menu Artikel di halaman admin.', 'gambar' => 'images/kegiatan-pelatihan-pencatatan-kas.jpeg', 'status' => 'terbit', 'tanggal' => '2026-11-05'],
            ['judul' => 'Kegiatan 4', 'kategori' => 'Kegiatan', 'isi' => 'Deskripsi Kegiatan 4 di PKBM Global Lentera Kasih. Ubah judul dan isi berita ini melalui menu Artikel di halaman admin.', 'gambar' => 'images/kegiatan-senam-luar-ruang.jpeg', 'status' => 'terbit', 'tanggal' => '2026-10-28'],
            ['judul' => 'Kegiatan 5', 'kategori' => 'Kegiatan', 'isi' => 'Deskripsi Kegiatan 5 di PKBM Global Lentera Kasih. Ubah judul dan isi berita ini melalui menu Artikel di halaman admin.', 'gambar' => 'images/kegiatan-kelas-menggambar.jpeg', 'status' => 'terbit', 'tanggal' => '2026-10-20'],
            ['judul' => 'Kegiatan 6', 'kategori' => 'Kegiatan', 'isi' => 'Deskripsi Kegiatan 6 di PKBM Global Lentera Kasih. Ubah judul dan isi berita ini melalui menu Artikel di halaman admin.', 'gambar' => 'images/kegiatan-ruang-komputer.jpeg', 'status' => 'terbit', 'tanggal' => '2026-10-12'],
        ];

        foreach ($rows as $row) {
            Article::updateOrCreate(['judul' => $row['judul']], $row);
        }
    }
}
