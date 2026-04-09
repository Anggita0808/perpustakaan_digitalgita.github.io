<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Buku - Library</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/anggota.css') }}">
</head>
<body>
    <nav class="navbar-admin">
        <div class="nav-brand">[PERPUS] Library</div>
        <div class="nav-right">
            <span>{{ Auth::user()->name }} | Anggota</span>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </nav>

    <div style="max-width:980px;margin:24px auto;padding:0 20px;">
        <h3 style="font-size:15px;font-weight:700;color:#1a2a5e;margin-bottom:12px;border-bottom:2px solid #b8c8f0;padding-bottom:6px;">
            Daftar Buku Perpustakaan
        </h3>

        <form method="GET" action="{{ route('anggota.daftar.buku') }}" style="margin-bottom:14px;display:flex;gap:8px;">
            <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari buku berdasarkan judul atau penulis..."
                style="flex:1;padding:8px 12px;border:1px solid #b8c8f0;font-family:Poppins,sans-serif;font-size:13px;">
            <button type="submit" class="btn-register">Cari</button>
        </form>

        <table style="width:100%;border-collapse:collapse;font-size:13px;">
            <thead>
                <tr style="background:#5a7abf;color:#fff;">
                    <th style="padding:9px 12px;border:1px solid #3a5a9f;text-align:left;">No</th>
                    <th style="padding:9px 12px;border:1px solid #3a5a9f;text-align:left;">Judul Buku</th>
                    <th style="padding:9px 12px;border:1px solid #3a5a9f;text-align:left;">Penulis</th>
                    <th style="padding:9px 12px;border:1px solid #3a5a9f;text-align:left;">Tahun Terbit</th>
                    <th style="padding:9px 12px;border:1px solid #3a5a9f;text-align:left;">Stok</th>
                    <th style="padding:9px 12px;border:1px solid #3a5a9f;text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bukus as $i => $buku)
                <tr style="background:{{ $i%2==0?'#fff':'#eef3fc' }};">
                    <td style="padding:9px 12px;border:1px solid #b8c8f0;">{{ $i+1 }}</td>
                    <td style="padding:9px 12px;border:1px solid #b8c8f0;font-weight:600;">{{ $buku->judul }}</td>
                    <td style="padding:9px 12px;border:1px solid #b8c8f0;">{{ $buku->penulis }}</td>
                    <td style="padding:9px 12px;border:1px solid #b8c8f0;">{{ $buku->tahun_terbit }}</td>
                    <td style="padding:9px 12px;border:1px solid #b8c8f0;">{{ $buku->stok }}</td>
                    <td style="padding:9px 12px;border:1px solid #b8c8f0;text-align:center;">
                        <a href="{{ route('anggota.buku.detail', $buku->id) }}" class="btn-register">Detail / Pinjam</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="padding:16px;text-align:center;color:#aaa;border:1px solid #b8c8f0;">Belum ada buku tersedia.</td></tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top:16px;">
            <a href="{{ route('anggota.dashboard') }}" class="btn-login">&laquo; Kembali ke Dashboard</a>
        </div>
    </div>
</body>
</html>
