<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Admin {{ $profil->nama }}</title>
    <link rel="icon" href="{{ $profil->logo_url }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/pkbm.css') }}" rel="stylesheet">
</head>
<body>
@php
    $menu = [
        ['admin.dashboard', 'Dashboard', 'admin.dashboard'],
        ['admin.profil.edit', 'Profil Lembaga', 'admin.profil.*'],
        ['admin.programs.index', 'Program', 'admin.programs.*'],
        ['admin.articles.index', 'Artikel', 'admin.articles.*'],
        ['admin.galleries.index', 'Galeri', 'admin.galleries.*'],
    ];
    if (auth()->user()->isAdmin()) {
        $menu[] = ['admin.users.index', 'User', 'admin.users.*'];
    }
@endphp
<div class="admin-wrap">
    <aside class="admin-side py-4">
        <div class="px-4 pb-3 d-flex align-items-center gap-2 fw-bold">
            <img src="{{ $profil->logo_url }}" alt="Logo" width="36" height="36"> Admin
        </div>
        @foreach ($menu as [$rute, $label, $pola])
            <a href="{{ route($rute) }}" class="{{ request()->routeIs($pola) ? 'active' : '' }}">{{ $label }}</a>
        @endforeach
        <a href="{{ route('home') }}" target="_blank">Lihat Website</a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </aside>

    <main class="admin-main">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <h1 class="h4 text-pk mb-0">@yield('heading')</h1>
            <span class="small text-muted-pk">{{ auth()->user()->name }} ({{ auth()->user()->role_label }})</span>
        </div>

        @include('partials.flash')

        @yield('content')
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
