<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

trait PkbmHelpers
{
    /**
     * Simpan file gambar ke public/uploads/{folder}. Jika tidak ada file baru,
     * kembalikan path lama. File lama (hasil upload) dihapus saat diganti.
     */
    protected function saveImage(Request $request, string $field, string $folder, ?string $old = null): ?string
    {
        if (! $request->hasFile($field)) {
            return $old;
        }

        $file = $request->file($field);
        $name = Str::uuid() . '.' . strtolower($file->getClientOriginalExtension());
        $file->move(public_path('uploads/' . $folder), $name);

        $this->deleteImage($old);

        return 'uploads/' . $folder . '/' . $name;
    }

    /** Hanya menghapus file hasil upload (folder uploads/), foto bawaan di images/ aman. */
    protected function deleteImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/') && file_exists(public_path($path))) {
            @unlink(public_path($path));
        }
    }

    /** Pesan validasi berbahasa Indonesia. */
    protected function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'string' => ':attribute harus berupa teks.',
            'max.string' => ':attribute maksimal :max karakter.',
            'max.file' => 'Ukuran :attribute maksimal :max KB.',
            'min.string' => ':attribute minimal :min karakter.',
            'image' => ':attribute harus berupa gambar.',
            'mimes' => 'Format :attribute harus :values.',
            'email' => 'Format email tidak valid.',
            'unique' => ':attribute sudah dipakai.',
            'confirmed' => 'Konfirmasi :attribute tidak cocok.',
            'in' => ':attribute tidak valid.',
            'date' => ':attribute bukan tanggal yang valid.',
            'alpha_dash' => ':attribute hanya boleh berisi huruf, angka, strip, dan garis bawah.',
        ];
    }
}
