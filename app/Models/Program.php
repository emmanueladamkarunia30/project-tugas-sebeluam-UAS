<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    public const KATEGORI = ['Kesetaraan', 'PAUD', 'Keaksaraan', 'Kursus', 'Pelatihan', 'Pemberdayaan'];

    protected $fillable = ['nama', 'kategori', 'deskripsi', 'durasi', 'biaya', 'gambar'];

    public function getGambarUrlAttribute(): ?string
    {
        return $this->gambar ? asset($this->gambar) : null;
    }
}
