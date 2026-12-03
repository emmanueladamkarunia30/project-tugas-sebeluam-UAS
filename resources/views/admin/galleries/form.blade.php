@extends('layouts.admin')

@section('title', $gallery->exists ? 'Ubah Foto' : 'Tambah Foto')
@section('heading', $gallery->exists ? 'Ubah Foto Galeri' : 'Tambah Foto Galeri')

@section('content')
<form action="{{ $gallery->exists ? route('admin.galleries.update', $gallery) : route('admin.galleries.store') }}" method="POST" enctype="multipart/form-data" class="card-pk p-3">
    @csrf
    @if ($gallery->exists)
        @method('PUT')
    @endif

    <div class="row g-3">
        <div class="col-md-8">
            <label class="form-label fw-semibold" for="judul">Judul</label>
            <input type="text" id="judul" name="judul" class="form-control" value="{{ old('judul', $gallery->judul) }}" required>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold" for="kategori">Kategori</label>
            <select id="kategori" name="kategori" class="form-select" required>
                @foreach (\App\Models\Gallery::KATEGORI as $opsi)
                    <option value="{{ $opsi }}" @selected(old('kategori', $gallery->kategori) === $opsi)>{{ $opsi }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12">
            <label class="form-label fw-semibold" for="gambar">
                Foto (jpg/png/webp, maks 4 MB){{ $gallery->exists ? ' - kosongkan jika tidak diganti' : '' }}
            </label>
            <input type="file" id="gambar" name="gambar" class="form-control" accept="image/*" {{ $gallery->exists ? '' : 'required' }}>
            @if ($gallery->exists)
                <img src="{{ $gallery->gambar_url }}" alt="" height="90" class="mt-2 rounded">
            @endif
        </div>
    </div>

    <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-pk">Simpan</button>
        <a href="{{ route('admin.galleries.index') }}" class="btn btn-outline-pk">Batal</a>
    </div>
</form>
@endsection
