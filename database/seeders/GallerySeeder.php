<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['judul' => 'Kegiatan 1', 'kategori' => 'Kegiatan', 'gambar' => 'images/kegiatan-cabin-bnn-foto-bersama.jpeg'],
            ['judul' => 'Kegiatan 2', 'kategori' => 'Kegiatan', 'gambar' => 'images/kegiatan-cabin-character-building.jpeg'],
            ['judul' => 'Kegiatan 3', 'kategori' => 'Kegiatan', 'gambar' => 'images/kegiatan-foto-bersama-pakaian-adat.jpeg'],
            ['judul' => 'Kegiatan 4', 'kategori' => 'Kegiatan', 'gambar' => 'images/kegiatan-kunjungan-supermarket.jpeg'],
            ['judul' => 'Kegiatan 5', 'kategori' => 'Kegiatan', 'gambar' => 'images/kegiatan-pelatihan-pencatatan-kas.jpeg'],
            ['judul' => 'Kegiatan 6', 'kategori' => 'Kegiatan', 'gambar' => 'images/kegiatan-kelas-menggambar.jpeg'],
            ['judul' => 'Kegiatan 7', 'kategori' => 'Fasilitas', 'gambar' => 'images/kegiatan-ruang-komputer.jpeg'],
            ['judul' => 'Kegiatan 8', 'kategori' => 'Ujian', 'gambar' => 'images/kegiatan-ujian-kesetaraan.jpeg'],
            ['judul' => 'Kegiatan 9', 'kategori' => 'Kegiatan', 'gambar' => 'images/kegiatan-senam-luar-ruang.jpeg'],
        ];

        foreach ($rows as $row) {
            Gallery::updateOrCreate(['judul' => $row['judul']], $row);
        }
    }
}
