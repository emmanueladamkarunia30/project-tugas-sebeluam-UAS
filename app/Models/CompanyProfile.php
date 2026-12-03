<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    protected $fillable = [
        'nama', 'tagline', 'sambutan', 'sejarah', 'visi', 'misi',
        'alamat', 'email', 'telepon', 'logo', 'foto',
    ];

    public function getLogoUrlAttribute(): string
    {
        return asset($this->logo ?: 'images/logo.png');
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? asset($this->foto) : null;
    }
}
