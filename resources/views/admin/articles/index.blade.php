@extends('layouts.admin')

@section('title', 'Artikel')
@section('heading', 'Kelola Artikel')

@section('content')
<div class="card-pk p-3">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
        <form method="GET" class="d-flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari judul...">
            <button type="submit" class="btn btn-outline-pk">Cari</button>
        </form>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.articles.pdf') }}" target="_blank" class="btn btn-outline-pk">Cetak PDF</a>
            <a href="{{ route('admin.articles.create') }}" class="btn btn-pk">Tambah Artikel</a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>No</th><th>Gambar</th><th>Judul</th><th>Kategori</th><th>Tanggal</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse ($articles as $item)
                    <tr>
                        <td>{{ $articles->firstItem() + $loop->index }}</td>
                        <td>
                            @if ($item->gambar_url)
                                <img src="{{ $item->gambar_url }}" alt="" class="table-thumb">
                            @else
                                <span class="text-muted-pk">-</span>
                            @endif
                        </td>
                        <td>{{ $item->judul }}</td>
                        <td>{{ $item->kategori }}</td>
                        <td>{{ $item->tanggal->format('d-m-Y') }}</td>
                        <td><span class="badge {{ $item->status === 'terbit' ? 'text-bg-success' : 'text-bg-secondary' }}">{{ ucfirst($item->status) }}</span></td>
                        <td class="text-nowrap">
                            <a href="{{ route('admin.articles.edit', $item) }}" class="btn btn-sm btn-outline-pk">Ubah</a>
                            @if (auth()->user()->isAdmin())
                                <form action="{{ route('admin.articles.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus artikel ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted-pk">Belum ada artikel.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $articles->links('pagination.pkbm') }}
</div>
@endsection
