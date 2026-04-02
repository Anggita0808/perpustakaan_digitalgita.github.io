<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Petugas - iPerpus</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dark.css') }}">
</head>
<body>
<div class="admin-layout">
    @include('partials.sidebar-petugas')
    <div class="admin-main">
        <div class="topbar">
            <span class="topbar-title">Dashboard Petugas</span>
            <div class="topbar-right">
                <div class="topbar-user">
                    <div class="user-avatar-placeholder">{{ strtoupper(substr(Auth::user()->name,0,1)) }}</div>
                    <span>{{ Auth::user()->name }}</span>
                </div>
            </div>
        </div>
        <div class="admin-content">
            <div class="dash-cards">
                <a href="{{ route('petugas.buku') }}" class="dash-card-dark">
                    <i class="fas fa-book" style="color:#e74c3c;"></i>
                    <h4>Kelola Buku</h4><p>Tambah, edit, dan hapus koleksi buku</p>
                </a>
                <a href="{{ route('petugas.pengajuan') }}" class="dash-card-dark">
                    <i class="fas fa-file-alt" style="color:#9b59b6;"></i>
                    <h4>Pengajuan</h4><p>Kelola pengajuan peminjaman dari anggota</p>
                </a>
                <a href="{{ route('petugas.pengembalian') }}" class="dash-card-dark">
                    <i class="fas fa-undo-alt" style="color:#1abc9c;"></i>
                    <h4>Pengembalian</h4><p>Proses pengembalian buku dari anggota</p>
                </a>
            </div>
            <div class="dash-cards row2" style="margin-top:20px;">
                <a href="{{ route('petugas.profile') }}" class="dash-card-dark">
                    <i class="fas fa-user-circle" style="color:#3498db;"></i>
                    <h4>Profile</h4><p>Lihat dan edit profil akun petugas</p>
                </a>
            </div>
        </div>
        <div class="admin-footer"><span>&copy; {{ date('Y') }} iPerpus</span></div>
    </div>
</div>
</body>
</html>
