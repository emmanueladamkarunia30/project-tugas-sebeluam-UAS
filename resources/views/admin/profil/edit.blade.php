@extends('layouts.admin')

@section('title', 'Profil Lembaga')
@section('heading', 'Profil Lembaga')

@section('content')
<form action="{{ route('admin.profil.update') }}" method="POST" enctype="multipart/form-data" class="card-pk p-3">
    @csrf
    @method('PUT')

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label fw-semibold" for="nama">Nama Lembaga</label>
            <input type="text" id="nama" name="nama" class="form-control" value="{{ old('nama', $company->nama) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold" for="tagline">Tagline</label>
            <input type="text" id="tagline" name="tagline" class="form-control" value="{{ old('tagline', $company->tagline) }}">
        </div>
        <div class="col-12">
            <label class="form-label fw-semibold" for="sambutan">Sambutan (tampil di Beranda)</label>
            <textarea id="sambutan" name="sambutan" rows="3" class="form-control">{{ old('sambutan', $company->sambutan) }}</textarea>
        </div>
        <div class="col-12">
            <label class="form-label fw-semibold" for="sejarah">Sejarah Singkat</label>
            <textarea id="sejarah" name="sejarah" rows="3" class="form-control">{{ old('sejarah', $company->sejarah) }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold" for="visi">Visi</label>
            <textarea id="visi" name="visi" rows="4" class="form-control">{{ old('visi', $company->visi) }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold" for="misi">Misi</label>
            <textarea id="misi" name="misi" rows="4" class="form-control">{{ old('misi', $company->misi) }}</textarea>
        </div>
        <div class="col-12">
            <label class="form-label fw-semibold" for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat" rows="2" class="form-control" required>{{ old('alamat', $company->alamat) }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold" for="email">Email</label>
            <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $company->email) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold" for="telepon">Telepon</label>
            <input type="text" id="telepon" name="telepon" class="form-control" value="{{ old('telepon', $company->telepon) }}">
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold" for="logo">Logo (jpg/png/webp, maks 2 MB)</label>
            <input type="file" id="logo" name="logo" class="form-control" accept="image/*">
            @if ($company->exists)
                <img src="{{ $company->logo_url }}" alt="Logo" height="64" class="mt-2">
            @endif
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold" for="foto">Foto Lembaga (maks 4 MB)</label>
            <input type="file" id="foto" name="foto" class="form-control" accept="image/*">
            @if ($company->foto_url)
                <img src="{{ $company->foto_url }}" alt="Foto" height="80" class="mt-2 rounded">
            @endif
        </div>
    </div>

    <div class="mt-4">
        <button type="submit" class="btn btn-pk">Simpan</button>
    </div>
</form>
@endsection
