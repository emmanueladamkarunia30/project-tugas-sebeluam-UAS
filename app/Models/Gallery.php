<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    public const KATEGORI = ['Kegiatan', 'Fasilitas', 'Ujian', 'Prestasi'];

    protected $fillable = ['judul', 'kategori', 'gambar'];

    public function getGambarUrlAttribute(): string
    {
        return asset($this->gambar);
    }
}
