@extends('layouts.admin')

@section('title', 'Galeri')
@section('heading', 'Kelola Galeri')

@section('content')
<div class="card-pk p-3">
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.galleries.create') }}" class="btn btn-pk">Tambah Foto</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>No</th><th>Foto</th><th>Judul</th><th>Kategori</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse ($galleries as $foto)
                    <tr>
                        <td>{{ $galleries->firstItem() + $loop->index }}</td>
                        <td><img src="{{ $foto->gambar_url }}" alt="" class="table-thumb"></td>
                        <td>{{ $foto->judul }}</td>
                        <td>{{ $foto->kategori }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('admin.galleries.edit', $foto) }}" class="btn btn-sm btn-outline-pk">Ubah</a>
                            @if (auth()->user()->isAdmin())
                                <form action="{{ route('admin.galleries.destroy', $foto) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus foto ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted-pk">Belum ada foto.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $galleries->links('pagination.pkbm') }}
</div>
@endsection
