@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
<div class="row g-3 mb-4">
    @foreach ($jumlah as $label => $angka)
        <div class="col-6 col-lg-3">
            <div class="card-pk p-3">
                <div class="fs-2 fw-bold text-pk">{{ $angka }}</div>
                <div class="text-muted-pk">{{ $label }}</div>
            </div>
        </div>
    @endforeach
</div>

<div class="card-pk p-3">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
        <h2 class="h5 mb-0">Artikel Terbaru</h2>
        <a href="{{ route('admin.articles.pdf') }}" target="_blank" class="btn btn-pk btn-sm">Cetak Laporan PDF</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Judul</th><th>Tanggal</th><th>Status</th></tr></thead>
            <tbody>
                @forelse ($artikelTerbaru as $item)
                    <tr>
                        <td>{{ $item->judul }}</td>
                        <td>{{ $item->tanggal->format('d-m-Y') }}</td>
                        <td><span class="badge {{ $item->status === 'terbit' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ ucfirst($item->status) }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="text-center text-muted-pk">Belum ada artikel.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
