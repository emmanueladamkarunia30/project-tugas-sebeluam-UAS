<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Artikel</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #222; }
        h1 { font-size: 16px; margin: 0 0 2px 0; }
        .sub { color: #555; margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #999; padding: 6px; text-align: left; vertical-align: top; }
        th { background: #fed7aa; }
        .center { text-align: center; }
    </style>
</head>
<body>
    <h1>Laporan Data Artikel</h1>
    <div class="sub">
        {{ $profil->nama }}<br>
        Dicetak pada {{ $tanggal }} &middot; Total {{ $articles->count() }} artikel
    </div>

    <table>
        <thead>
            <tr>
                <th class="center" style="width:30px">No</th>
                <th>Judul</th>
                <th style="width:90px">Kategori</th>
                <th style="width:75px">Tanggal</th>
                <th style="width:55px">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($articles as $item)
                <tr>
                    <td class="center">{{ $loop->iteration }}</td>
                    <td>{{ $item->judul }}</td>
                    <td>{{ $item->kategori }}</td>
                    <td>{{ $item->tanggal->format('d-m-Y') }}</td>
                    <td>{{ ucfirst($item->status) }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="center">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
