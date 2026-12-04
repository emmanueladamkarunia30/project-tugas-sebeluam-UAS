@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
{{-- HERO --}}
<section class="container py-5">
    <div class="row align-items-center g-4">
        <div class="col-lg-6">
            <h1 class="display-5 fw-bold text-pk">{{ $profil->tagline ?: $profil->nama }}</h1>
            <p class="lead text-muted-pk mt-3">{{ $profil->sambutan }}</p>
            <a href="{{ route('program') }}" class="btn btn-pk btn-lg mt-3">Lihat Program</a>
        </div>
        <div class="col-lg-6">
            <img src="{{ asset('images/kegiatan-ujian-kesetaraan.jpeg') }}" alt="Peserta ujian kesetaraan {{ $profil->nama }}" class="w-100 pk-hero-img">
        </div>
    </div>
</section>

{{-- STATISTIK (dikosongkan, isi sendiri nanti) --}}
<section class="container">
    <div class="row g-3">
        @foreach (['Siswa', 'Pengajar', 'Prestasi'] as $label)
            <div class="col-md-4">
                <div class="card-pk text-center p-3">
                    <div class="fs-2 fw-bold text-pk">&mdash;</div>
                    <div class="text-muted-pk">{{ $label }}</div>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- PROGRAM --}}
<section class="container mt-5">
    <h2 class="h3 text-pk mb-3">Program Unggulan</h2>
    <div class="row g-3">
        @php $warna = ['#fb923c', '#fdba74', '#fbbf24']; @endphp
        @forelse ($programs as $program)
            <div class="col-md-4">
                <div class="card-pk p-3 h-100">
                    <div class="pk-bar" style="background:{{ $warna[$loop->index % 3] }}"></div>
                    <span class="pk-chip mt-3">{{ $program->kategori }}</span>
                    <h3 class="h5 mt-2">{{ $program->nama }}</h3>
                    <p class="text-muted-pk small mb-0">{{ $program->deskripsi }}</p>
                </div>
            </div>
        @empty
            <p class="text-muted-pk">Belum ada program.</p>
        @endforelse
    </div>
</section>

{{-- BERITA TERBARU --}}
<section class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="h3 text-pk mb-0">Berita Terbaru</h2>
        <a href="{{ route('berita') }}">Semua berita &rarr;</a>
    </div>
    <div class="row g-3">
        @forelse ($berita as $item)
            <div class="col-md-4">
                <div class="card-pk p-3 h-100">
                    @if ($item->gambar_url)
                        <img src="{{ $item->gambar_url }}" alt="{{ $item->judul }}" class="pk-thumb">
                    @endif
                    <p class="small text-muted-pk mt-3 mb-1">{{ $item->tanggal->translatedFormat('d F Y') }}</p>
                    <h3 class="h5"><a class="text-decoration-none" href="{{ route('berita.show', $item) }}">{{ $item->judul }}</a></h3>
                    <p class="text-muted-pk small">{{ \Illuminate\Support\Str::limit(strip_tags($item->isi), 90) }}</p>
                    <a href="{{ route('berita.show', $item) }}" class="btn btn-pk btn-sm">Lihat Detail</a>
                </div>
            </div>
        @empty
            <p class="text-muted-pk">Belum ada berita.</p>
        @endforelse
    </div>
</section>
@endsection