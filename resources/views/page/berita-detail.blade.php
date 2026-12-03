@extends('layouts.public')

@section('title', $article->judul)

@section('content')
<section class="container py-5" style="max-width:860px">
    <a href="{{ route('berita') }}" class="small">&larr; Kembali ke berita</a>
    <h1 class="text-pk mt-3">{{ $article->judul }}</h1>
    <p class="text-muted-pk">
        <span class="pk-chip">{{ $article->kategori }}</span>
        <span class="ms-2">{{ $article->tanggal->translatedFormat('d F Y') }}</span>
    </p>

    @if ($article->gambar_url)
        <img src="{{ $article->gambar_url }}" alt="{{ $article->judul }}" class="w-100 mb-4" style="max-height:420px;object-fit:cover;border-radius:12px">
    @endif

    <div>{!! nl2br(e($article->isi)) !!}</div>

    @if ($lain->count())
        <h2 class="h5 text-pk mt-5">Berita lainnya</h2>
        <ul>
            @foreach ($lain as $item)
                <li><a href="{{ route('berita.show', $item) }}">{{ $item->judul }}</a></li>
            @endforeach
        </ul>
    @endif
</section>
@endsection
