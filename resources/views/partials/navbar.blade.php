<nav class="navbar navbar-expand-lg bg-white border-bottom sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold text-pk" href="{{ route('home') }}">
            <img src="{{ $profil->logo_url }}" alt="Logo {{ $profil->nama }}" width="44" height="44">
            <span>{{ $profil->nama }}</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuUtama" aria-label="Menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menuUtama">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
                @foreach ([['home', 'Beranda'], ['profil', 'Profil'], ['program', 'Program'], ['berita', 'Berita'], ['galeri', 'Galeri']] as [$rute, $label])
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs($rute . '*') ? 'active' : '' }}" href="{{ route($rute) }}">{{ $label }}</a>
                    </li>
                @endforeach
                <li class="nav-item ms-lg-2">
                    @auth
                        <a class="btn btn-pk" href="{{ route('admin.dashboard') }}">Dashboard</a>
                    @else
                        <a class="btn btn-pk" href="{{ route('login') }}">Login</a>
                    @endauth
                </li>
            </ul>
        </div>
    </div>
</nav>
