<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\PkbmHelpers;
use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GalleryController extends Controller
{
    use PkbmHelpers;

    public function index()
    {
        $galleries = Gallery::latest('id')->paginate(6);

        return view('admin.galleries.index', compact('galleries'));
    }

    public function create()
    {
        return view('admin.galleries.form', ['gallery' => new Gallery(['kategori' => 'Kegiatan'])]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:150',
            'kategori' => ['required', Rule::in(Gallery::KATEGORI)],
            'gambar' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096',
        ], $this->messages());

        $data['gambar'] = $this->saveImage($request, 'gambar', 'galleries');

        Gallery::create($data);

        return redirect()->route('admin.galleries.index')->with('success', 'Foto galeri berhasil ditambahkan.');
    }

    public function edit(Gallery $gallery)
    {
        return view('admin.galleries.form', compact('gallery'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:150',
            'kategori' => ['required', Rule::in(Gallery::KATEGORI)],
            'gambar' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
        ], $this->messages());

        $data['gambar'] = $this->saveImage($request, 'gambar', 'galleries', $gallery->gambar);

        $gallery->update($data);

        return redirect()->route('admin.galleries.index')->with('success', 'Foto galeri berhasil diubah.');
    }

    public function destroy(Gallery $gallery)
    {
        $this->deleteImage($gallery->gambar);
        $gallery->delete();

        return redirect()->route('admin.galleries.index')->with('success', 'Foto galeri berhasil dihapus.');
    }
}
