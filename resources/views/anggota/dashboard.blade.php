<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Anggota - iPerpus</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/anggota.css') }}">
</head>
<body>
    <nav class="navbar-admin">
        <div class="nav-brand"><i class="fas fa-book-open"></i> iPerpus</div>
        <div class="nav-right">
            <span>Halo, {{ Auth::user()->name }} &nbsp;|&nbsp; Anggota</span>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </nav>

    <div class="anggota-container">
        <div class="anggota-cards">
            <a href="{{ route('katalog') }}" class="anggota-card" style="border-top:3px solid #e67e22;">
                <i class="fas fa-book-open" style="color:#e67e22;"></i>
                <h4>Katalog Buku</h4>
                <p>Jelajahi koleksi buku digital kami</p>
            </a>
            <a href="{{ route('anggota.pinjaman.saya') }}" class="anggota-card" style="border-top:3px solid #3498db;">
                <i class="fas fa-bookmark" style="color:#3498db;"></i>
                <h4>Pinjaman Saya</h4>
                <p>Lihat daftar buku yang sedang dipinjam</p>
            </a>
            <a href="{{ route('anggota.daftar.buku') }}" class="anggota-card" style="border-top:3px solid #8e44ad;">
                <i class="fas fa-list-alt" style="color:#8e44ad;"></i>
                <h4>Daftar Buku</h4>
                <p>Lihat semua koleksi buku perpustakaan</p>
            </a>
            <a href="{{ route('anggota.pemberitahuan') }}" class="anggota-card" style="border-top:3px solid #e74c3c;">
                <i class="fas fa-bell" style="color:#e74c3c;"></i>
                <h4>Pemberitahuan</h4>
                <p>Lihat notifikasi denda dan informasi peminjaman</p>
            </a>
            <a href="{{ route('anggota.profil') }}" class="anggota-card" style="border-top:3px solid #2ecc71;">
                <i class="fas fa-user-circle" style="color:#2ecc71;"></i>
                <h4>Profil</h4>
                <p>Lihat dan edit profil akun anggota</p>
            </a>
        </div>
    </div>
</body>
</html>
