@extends('layouts.admin')

@section('title', $user->exists ? 'Ubah User' : 'Tambah User')
@section('heading', $user->exists ? 'Ubah User' : 'Tambah User')

@section('content')
<form action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}" method="POST" class="card-pk p-3">
    @csrf
    @if ($user->exists)
        @method('PUT')
    @endif

    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label fw-semibold" for="name">Nama</label>
            <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold" for="username">Username (opsional)</label>
            <input type="text" id="username" name="username" class="form-control" value="{{ old('username', $user->username) }}">
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold" for="email">Email</label>
            <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold" for="phone">No. HP</label>
            <input type="text" id="phone" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
        </div>
        <div class="col-12">
            <label class="form-label fw-semibold" for="address">Alamat</label>
            <textarea id="address" name="address" rows="2" class="form-control">{{ old('address', $user->address) }}</textarea>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold" for="role">Role</label>
            <select id="role" name="role" class="form-select" required>
                @foreach (\App\Models\User::ROLES as $nilai => $label)
                    <option value="{{ $nilai }}" @selected(old('role', $user->role) === $nilai)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-6 d-flex align-items-end">
            <div class="form-check">
                <input type="checkbox" id="is_active" name="is_active" value="1" class="form-check-input" @checked(old('is_active', $user->is_active))>
                <label for="is_active" class="form-check-label">Akun aktif</label>
            </div>
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold" for="password">Password{{ $user->exists ? ' (kosongkan jika tidak diganti)' : '' }}</label>
            <input type="password" id="password" name="password" class="form-control" {{ $user->exists ? '' : 'required' }} autocomplete="new-password">
        </div>
        <div class="col-md-6">
            <label class="form-label fw-semibold" for="password_confirmation">Konfirmasi Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" autocomplete="new-password">
        </div>
    </div>

    <div class="mt-4 d-flex gap-2">
        <button type="submit" class="btn btn-pk">Simpan</button>
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-pk">Batal</a>
    </div>
</form>
@endsection
