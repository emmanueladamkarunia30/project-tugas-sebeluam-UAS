<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin | {{ $profil->nama }}</title>
    <link rel="icon" href="{{ $profil->logo_url }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/pkbm.css') }}" rel="stylesheet">
</head>
<body>
<div class="login-bg">
    <div class="card-pk p-4 w-100" style="max-width:400px">
        <div class="text-center mb-3">
            <img src="{{ $profil->logo_url }}" alt="Logo" height="72">
            <h1 class="h4 text-pk mt-2 mb-0">Login Admin</h1>
            <p class="small text-muted-pk mb-0">{{ $profil->nama }}</p>
        </div>

        @include('partials.flash')

        <form action="{{ route('login.attempt') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label fw-semibold">Email</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus autocomplete="email">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label fw-semibold">Password</label>
                <input type="password" id="password" name="password" class="form-control" required>
            </div>
            <div class="form-check mb-3">
                <input type="checkbox" id="remember" name="remember" value="1" class="form-check-input">
                <label for="remember" class="form-check-label">Ingat saya</label>
            </div>
            <button type="submit" class="btn btn-pk w-100">Login</button>
        </form>

        <p class="text-center small text-muted-pk mt-3 mb-1">
            Email : admin@example.com<br>
            Password : admin<br>
            Rekayasa Web | SI UNPAM
        </p>
        <p class="text-center small mb-0"><a href="{{ route('home') }}">&larr; Kembali ke beranda</a></p>
    </div>
</div>
</body>
</html>
