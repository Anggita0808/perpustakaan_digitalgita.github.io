<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Notifikasi - Library</title>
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

    <div style="max-width:700px;margin:40px auto;padding:0 20px;">
        <div style="background:#fff;border:1px solid #b8c8f0;padding:24px;">
            <h3 style="font-size:15px;font-weight:700;color:#1a2a5e;margin-bottom:6px;border-bottom:2px solid #b8c8f0;padding-bottom:8px;">
                Detail Pemberitahuan
            </h3>
            <p style="font-size:13px;color:#555;margin-bottom:16px;">Halo, {{ Auth::user()->name }}</p>

            <div style="background:#eef3fc;border:1px solid #b8c8f0;padding:14px 16px;font-size:13px;color:#333;line-height:1.8;margin-bottom:20px;">
                {!! nl2br(e($notifikasi->pesan)) !!}
            </div>

            <div style="display:flex;gap:10px;justify-content:flex-end;">
                <a href="{{ route('anggota.pemberitahuan') }}" class="btn-login">&laquo; Kembali</a>
                <a href="{{ route('anggota.pemberitahuan') }}" class="btn-register">Mengerti</a>
            </div>
        </div>
    </div>
</body>
</html>
