<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Notifikasi - iPerpus</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/anggota.css') }}">
</head>
<body>
    <nav class="navbar-admin">
        <div class="nav-brand"><i class="fas fa-book-open"></i> iPerpus</div>
        <div class="nav-right">
            <span>{{ Auth::user()->name }} | Anggota</span>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </nav>

    <div class="notif-wrap">

        {{-- List notif di belakang (blur) --}}
        <div style="filter:blur(2px); pointer-events:none; opacity:.5;">
            <div class="notif-item">
                <div class="notif-icon notif-icon-green"><i class="fas fa-bell"></i></div>
                <div class="notif-text">Peminjaman buku kamu telah dikonfirmasi.</div>
                <span class="notif-lihat">Lihat Detail</span>
            </div>
        </div>
    </div>

    {{-- MODAL DETAIL --}}
    <div class="modal-notif-overlay active">
        <div class="modal-notif">
            <div class="modal-notif-icon {{ $notifikasi->tipe === 'denda' ? 'modal-notif-icon-red' : 'modal-notif-icon-green' }}">
                <i class="fas fa-bell"></i>
            </div>
            <h4>Halo, {{ Auth::user()->name }} 👋</h4>
            <div class="modal-notif-pesan">
                {!! nl2br(e($notifikasi->pesan)) !!}
            </div>
            <div class="modal-notif-btns">
                <a href="{{ route('anggota.pemberitahuan') }}" class="btn-notif-kembali">Kembali</a>
                <a href="{{ route('anggota.pemberitahuan') }}" class="btn-notif-mengerti">Mengerti</a>
            </div>
        </div>
    </div>
</body>
</html>
