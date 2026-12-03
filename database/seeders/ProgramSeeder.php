<?php

namespace Database\Seeders;

use App\Models\Program;
use Illuminate\Database\Seeder;

class ProgramSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['nama' => 'Paket A (setara SD)', 'kategori' => 'Kesetaraan', 'deskripsi' => 'Program pendidikan kesetaraan jenjang SD.'],
            ['nama' => 'Paket B (setara SMP)', 'kategori' => 'Kesetaraan', 'deskripsi' => 'Program pendidikan kesetaraan jenjang SMP.'],
            ['nama' => 'Paket C (setara SMA)', 'kategori' => 'Kesetaraan', 'deskripsi' => 'Program pendidikan kesetaraan jenjang SMA.'],
        ];

        foreach ($rows as $row) {
            Program::updateOrCreate(['nama' => $row['nama']], $row);
        }
    }
}
