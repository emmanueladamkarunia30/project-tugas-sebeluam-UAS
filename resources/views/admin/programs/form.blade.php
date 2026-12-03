@extends('layouts.admin')

@section('title', $program->exists ? 'Ubah Program' : 'Tambah Program')
@section('heading', $program->exists ? 'Ubah Program' : 'Tambah Program')

@section('content')
<form action="{{ $program->exists ? route('admin.programs.update', $program) : route('admin.programs.store') }}" method="POST" enctype="multipart/form-data" class="card-pk p-3">
    @csrf
    @if ($program->exists)
        @method('PUT')
    @endif

    <div class="row g-3">
        <div class="col-md-8">
            <label class="form-label fw-semibold" for="nama">Nama Program</label>
            <input type="text" id="nama" name="nama" class="form-control" value="{{ old('nama', $program->nama) }}" required>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold" for="kategori">Kategori</label>
            <select id="kategori" name="kategori" class="form-select" required>
                @foreach (\App\Models\Program::KATEGORI as $opsi)
                    <option value="{{ $opsi }}" @selected(old('kategori', $program->kategori) === $opsi)>{{ $opsi }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12">
            <label class="form-label fw-semibold" for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="3" class="form-control">{{ old('deskripsi', $program->deskripsi) }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold" for="durasi">Durasi (opsional)</label>
            <input type="text" id="durasi" name="durasi" class="form-control" value="{{ old('durasi', $program->durasi) }}">
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold" for="biaya">Biaya (opsional)</label>
            <input type="text" id="biaya" name="biaya" class="form-control" value="{{ old('biaya', $program->biaya) }}">
        </div>
        <div class="col-12">
            <label class="form-label fw-semibold" for="gambar">Gambar (opsional, jpg/png/webp, maks 2 MB)</label>
            <input type="file" id="gambar" name="gambar" class="form-control" accept="image/*">
            @if ($program->gambar_url)
                <img src="{{ $program->gambar_url }}" alt="" height="80" class="mt-2 rounded">
            @endif
        </div>
    </div>

    <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-pk">Simpan</button>
        <a href="{{ route('admin.programs.index') }}" class="btn btn-outline-pk">Batal</a>
    </div>
</form>
@endsection
