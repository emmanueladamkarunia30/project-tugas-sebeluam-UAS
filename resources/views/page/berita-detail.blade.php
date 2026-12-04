@extends('layouts.public')

@section('title', $article->judul)

@section('content')
<section class="container py-5">
    <a href="{{ route('berita') }}" class="btn btn-outline-pk mb-4">&larr; Kembali ke Daftar Berita</a>

    <div class="row g-4 align-items-start">
        <div class="col-lg-6">
            @if ($article->gambar_url)
                <img src="{{ $article->gambar_url }}" alt="{{ $article->judul }}" class="w-100"
                     style="max-height:480px;object-fit:cover;border-radius:12px;border:1px solid #fed7aa;box-shadow:0 .5rem 1rem rgba(0,0,0,.08)">
            @else
                <div class="pk-thumb-empty" style="height:320px"><img src="{{ $profil->logo_url }}" alt="Logo"></div>
            @endif
        </div>

        <div class="col-lg-6">
            <span class="pk-chip">{{ $article->kategori }}</span>
            <h1 class="text-pk mt-3">{{ $article->judul }}</h1>
            <p class="text-muted-pk small">{{ $article->tanggal->translatedFormat('d F Y') }}</p>

            <div class="mt-3">{!! nl2br(e($article->isi)) !!}</div>
        </div>
    </div>

    @if ($lain->count())
        <hr class="my-5">
        <h2 class="h5 text-pk">Berita lainnya</h2>
        <ul class="mb-0">
            @foreach ($lain as $item)
                <li><a href="{{ route('berita.show', $item) }}">{{ $item->judul }}</a></li>
            @endforeach
        </ul>
    @endif
</section>
@endsection