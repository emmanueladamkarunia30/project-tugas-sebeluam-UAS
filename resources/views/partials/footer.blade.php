<footer class="pk-footer mt-5">
    <div class="container py-4 d-flex flex-wrap justify-content-between gap-3 small">
        <strong>{{ $profil->nama }}</strong>
        <span style="max-width:520px">{{ $profil->alamat }}</span>
        <span>
            @if ($profil->email)
                <a href="mailto:{{ $profil->email }}">{{ $profil->email }}</a>
            @endif
            @if ($profil->telepon)
                <br>{{ $profil->telepon }}
            @endif
        </span>
    </div>
</footer>
