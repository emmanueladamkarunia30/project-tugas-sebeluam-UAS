<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    public const KATEGORI = ['Kegiatan', 'Pengumuman', 'Prestasi', 'Info Program'];

    protected $fillable = ['judul', 'kategori', 'isi', 'gambar', 'status', 'tanggal'];

    protected function casts(): array
    {
        return ['tanggal' => 'date'];
    }

    public function scopeTerbit($query)
    {
        return $query->where('status', 'terbit');
    }

    public function getGambarUrlAttribute(): ?string
    {
        return $this->gambar ? asset($this->gambar) : null;
    }
}
