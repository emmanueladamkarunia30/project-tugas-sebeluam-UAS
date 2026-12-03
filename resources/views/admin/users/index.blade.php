@extends('layouts.admin')

@section('title', 'User')
@section('heading', 'Kelola User')

@section('content')
<div class="card-pk p-3">
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('admin.users.create') }}" class="btn btn-pk">Tambah User</a>
    </div>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead><tr><th>No</th><th>Nama</th><th>Email</th><th>No. HP</th><th>Alamat</th><th>Role</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @foreach ($users as $user)
                    <tr>
                        <td>{{ $users->firstItem() + $loop->index }}</td>
                        <td>{{ $user->name }}<div class="small text-muted-pk">{{ $user->username }}</div></td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->phone ?: '-' }}</td>
                        <td>{{ $user->address ?: '-' }}</td>
                        <td><span class="badge {{ $user->isAdmin() ? 'text-bg-warning' : 'text-bg-secondary' }}">{{ $user->role_label }}</span></td>
                        <td><span class="badge {{ $user->is_active ? 'text-bg-success' : 'text-bg-danger' }}">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td class="text-nowrap">
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-pk">Ubah</a>
                            @if ($user->id !== auth()->id())
                                <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus user ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $users->links('pagination.pkbm') }}
</div>
@endsection
