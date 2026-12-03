<?php

namespace Database\Seeders;

use App\Models\CompanyProfile;
use Illuminate\Database\Seeder;

class CompanyProfileSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
'nama' => 'PKBM Global Lentera Kasih', 'tagline' => 'Pendidikan kesetaraan untuk masyarakat Pamulang', 'sambutan' => 'Selamat datang di website PKBM Global Lentera Kasih, Pusat Kegiatan Belajar Masyarakat di Pamulang, Tangerang Selatan, yang menyelenggarakan pendidikan kesetaraan Paket A, Paket B, dan Paket C.', 'sejarah' => 'Belum diisi. Ubah melalui menu Profil Lembaga di halaman admin.', 'visi' => 'Belum diisi. Ubah melalui menu Profil Lembaga di halaman admin.', 'misi' => 'Belum diisi. Ubah melalui menu Profil Lembaga di halaman admin.', 'alamat' => 'Perum Pamulang Permai 1 Blok A6 No. 8, Kelurahan Pamulang Barat, Kecamatan Pamulang, Kota Tangerang Selatan, Banten', 'email' => 'pkbm.glolenkapamulang@gmail.com', 'telepon' => null, 'logo' => 'images/logo.png', 'foto' => 'images/profil-lembaga.jpeg'
        ];

        CompanyProfile::updateOrCreate(['id' => 1], $data);
    }
}
