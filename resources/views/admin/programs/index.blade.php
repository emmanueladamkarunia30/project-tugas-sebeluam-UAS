@extends('layouts.admin')

@section('title', 'Program')
@section('heading', 'Kelola Program')

@section('content')
<div class="card-pk p-3">
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.programs.create') }}" class="btn btn-pk">Tambah Program</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>No</th><th>Gambar</th><th>Nama</th><th>Kategori</th><th>Durasi / Biaya</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse ($programs as $program)
                    <tr>
                        <td>{{ $programs->firstItem() + $loop->index }}</td>
                        <td>
                            @if ($program->gambar_url)
                                <img src="{{ $program->gambar_url }}" alt="" class="table-thumb">
                            @else
                                <span class="text-muted-pk">-</span>
                            @endif
                        </td>
                        <td>{{ $program->nama }}</td>
                        <td>{{ $program->kategori }}</td>
                        <td>{{ collect([$program->durasi, $program->biaya])->filter()->implode(' · ') ?: '-' }}</td>
                        <td class="text-nowrap">
                            <a href="{{ route('admin.programs.edit', $program) }}" class="btn btn-sm btn-outline-pk">Ubah</a>
                            @if (auth()->user()->isAdmin())
                                <form action="{{ route('admin.programs.destroy', $program) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus program ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted-pk">Belum ada program.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $programs->links('pagination.pkbm') }}
</div>
@endsection
