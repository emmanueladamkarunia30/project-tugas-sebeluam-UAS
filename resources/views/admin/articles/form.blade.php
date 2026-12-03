@extends('layouts.admin')

@section('title', $article->exists ? 'Ubah Artikel' : 'Tambah Artikel')
@section('heading', $article->exists ? 'Ubah Artikel' : 'Tambah Artikel')

@section('content')
<form action="{{ $article->exists ? route('admin.articles.update', $article) : route('admin.articles.store') }}" method="POST" enctype="multipart/form-data" class="card-pk p-3">
    @csrf
    @if ($article->exists)
        @method('PUT')
    @endif

    <div class="row g-3">
        <div class="col-12">
            <label class="form-label fw-semibold" for="judul">Judul</label>
            <input type="text" id="judul" name="judul" class="form-control" value="{{ old('judul', $article->judul) }}" required>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold" for="kategori">Kategori</label>
            <select id="kategori" name="kategori" class="form-select" required>
                @foreach (\App\Models\Article::KATEGORI as $opsi)
                    <option value="{{ $opsi }}" @selected(old('kategori', $article->kategori) === $opsi)>{{ $opsi }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold" for="tanggal">Tanggal</label>
            <input type="date" id="tanggal" name="tanggal" class="form-control" value="{{ old('tanggal', $article->tanggal?->format('Y-m-d')) }}" required>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold" for="status">Status</label>
            <select id="status" name="status" class="form-select" required>
                <option value="terbit" @selected(old('status', $article->status) === 'terbit')>Terbit</option>
                <option value="draft" @selected(old('status', $article->status) === 'draft')>Draft</option>
            </select>
        </div>
        <div class="col-12">
            <label class="form-label fw-semibold" for="isi">Isi Berita</label>
            <textarea id="isi" name="isi" rows="7" class="form-control" required>{{ old('isi', $article->isi) }}</textarea>
        </div>
        <div class="col-12">
            <label class="form-label fw-semibold" for="gambar">Gambar (opsional, jpg/png/webp, maks 2 MB)</label>
            <input type="file" id="gambar" name="gambar" class="form-control" accept="image/*">
            @if ($article->gambar_url)
                <img src="{{ $article->gambar_url }}" alt="" height="90" class="mt-2 rounded">
            @endif
        </div>
    </div>

    <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-pk">Simpan</button>
        <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-pk">Batal</a>
    </div>
</form>
@endsection
