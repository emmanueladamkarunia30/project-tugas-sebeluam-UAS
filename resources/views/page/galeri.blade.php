@extends('layouts.public')

@section('title', 'Galeri')

@section('content')
<section class="page-hero">
    <div class="container py-5">
        <h1 class="text-pk">Galeri</h1>
        <p class="text-muted-pk mb-0">Dokumentasi kegiatan {{ $profil->nama }}</p>
    </div>
</section>

<section class="container py-5">
    <div class="d-flex flex-wrap gap-2 mb-4">
        <a href="{{ route('galeri') }}" class="btn btn-sm {{ request('kategori') ? 'btn-outline-pk' : 'btn-pk' }}">Semua</a>
        @foreach ($kategori as $nama)
            <a href="{{ route('galeri', ['kategori' => $nama]) }}" class="btn btn-sm {{ request('kategori') === $nama ? 'btn-pk' : 'btn-outline-pk' }}">{{ $nama }}</a>
        @endforeach
    </div>

    <div class="row g-3 pk-gallery">
        @forelse ($galleries as $foto)
            <div class="col-6 col-md-4 col-lg-3">
                <a href="{{ $foto->gambar_url }}" target="_blank">
                    <img src="{{ $foto->gambar_url }}" alt="{{ $foto->judul }}" loading="lazy">
                </a>
                <div class="small text-muted-pk mt-1">{{ $foto->judul }}</div>
            </div>
        @empty
            <p class="text-muted-pk">Belum ada foto.</p>
        @endforelse
    </div>
</section>
@endsection
