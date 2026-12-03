@extends('layouts.public')

@section('title', 'Program')

@section('content')
<section class="page-hero">
    <div class="container py-5">
        <h1 class="text-pk">Program &amp; Layanan</h1>
        <p class="text-muted-pk mb-0">Program pendidikan yang tersedia di {{ $profil->nama }}</p>
    </div>
</section>

<section class="container py-5">
    @php $warna = ['#fb923c', '#fdba74', '#fbbf24']; @endphp
    <div class="row g-3">
        @forelse ($programs as $program)
            <div class="col-md-4">
                <div class="card-pk p-3 h-100">
                    @if ($program->gambar_url)
                        <img src="{{ $program->gambar_url }}" alt="{{ $program->nama }}" class="pk-thumb mb-3">
                    @else
                        <div class="pk-bar" style="background:{{ $warna[$loop->index % 3] }}"></div>
                    @endif
                    <span class="pk-chip mt-3">{{ $program->kategori }}</span>
                    <h2 class="h5 mt-2">{{ $program->nama }}</h2>
                    <p class="text-muted-pk small">{{ $program->deskripsi }}</p>
                    @if ($program->durasi || $program->biaya)
                        <p class="small fw-semibold mb-0">{{ collect([$program->durasi, $program->biaya])->filter()->implode(' · ') }}</p>
                    @endif
                </div>
            </div>
        @empty
            <p class="text-muted-pk">Belum ada program.</p>
        @endforelse
    </div>
</section>
@endsection
