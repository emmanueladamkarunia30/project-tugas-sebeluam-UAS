@extends('layouts.public')

@section('title', 'Berita')

@section('content')
<section class="page-hero">
    <div class="container py-5">
        <h1 class="text-pk">Berita &amp; Pengumuman</h1>
        <p class="text-muted-pk mb-0">Kabar dan kegiatan terbaru dari {{ $profil->nama }}</p>
    </div>
</section>

<section class="container py-5">
    @forelse ($articles as $item)
        <div class="card-pk p-3 mb-3 d-flex flex-column flex-md-row gap-3">
            @if ($item->gambar_url)
                <img src="{{ $item->gambar_url }}" alt="{{ $item->judul }}" class="pk-thumb-row">
            @else
                <div class="pk-thumb-row pk-thumb-empty"><img src="{{ $profil->logo_url }}" alt="Logo"></div>
            @endif
            <div>
                <span class="pk-chip">{{ $item->kategori }}</span>
                <span class="small text-muted-pk ms-2">{{ $item->tanggal->translatedFormat('d F Y') }}</span>
                <h2 class="h5 mt-2"><a class="text-decoration-none" href="{{ route('berita.show', $item) }}">{{ $item->judul }}</a></h2>
                <p class="text-muted-pk small mb-0">{{ \Illuminate\Support\Str::limit(strip_tags($item->isi), 160) }}</p>
                <a href="{{ route('berita.show', $item) }}" class="btn btn-pk btn-sm mt-3">Lihat Detail</a>
            </div>
        </div>
    @empty
        <p class="text-muted-pk">Belum ada berita.</p>
    @endforelse

    {{ $articles->links('pagination.pkbm') }}
</section>
@endsection