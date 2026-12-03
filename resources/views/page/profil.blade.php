@extends('layouts.public')

@section('title', 'Profil Lembaga')

@section('content')
<section class="page-hero">
    <div class="container py-5">
        <h1 class="text-pk">Profil Lembaga</h1>
        <p class="text-muted-pk mb-0">{{ $profil->nama }}</p>
    </div>
</section>

<section class="container py-5">
    <div class="row g-4 align-items-start">
        <div class="col-md-6">
            @if ($profil->foto_url)
                <img src="{{ $profil->foto_url }}" alt="Foto {{ $profil->nama }}" class="w-100" style="height:280px;object-fit:cover;object-position:center 60%;border-radius:12px">
            @else
                <div class="pk-thumb-empty" style="height:280px"><img src="{{ $profil->logo_url }}" alt="Logo"></div>
            @endif
        </div>
        <div class="col-md-6">
            <h2 class="h4 text-pk">Sejarah Singkat</h2>
            <p class="text-muted-pk">{!! nl2br(e($profil->sejarah)) !!}</p>
        </div>
    </div>

    <div class="row g-3 mt-3">
        <div class="col-md-4">
            <div class="card-pk p-3 h-100">
                <h3 class="h5 text-pk">Visi</h3>
                <p class="text-muted-pk small mb-0">{!! nl2br(e($profil->visi)) !!}</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-pk p-3 h-100">
                <h3 class="h5 text-pk">Misi</h3>
                <p class="text-muted-pk small mb-0">{!! nl2br(e($profil->misi)) !!}</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-pk p-3 h-100">
                <h3 class="h5 text-pk">Kontak</h3>
                <p class="text-muted-pk small mb-0">
                    {{ $profil->alamat }}<br>
                    @if ($profil->email)<a href="mailto:{{ $profil->email }}">{{ $profil->email }}</a><br>@endif
                    @if ($profil->telepon){{ $profil->telepon }}@endif
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
