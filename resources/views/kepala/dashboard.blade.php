<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - iPerpus</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dark.css') }}">
</head>
<body>
<div class="admin-layout">
    @include('partials.sidebar-kepala')
    <div class="admin-main">
        <div class="topbar">
            <span class="topbar-title">Dashboard Kepala Perpustakaan</span>
            <div class="topbar-right">
                <div class="topbar-user">
                    <div class="user-avatar-placeholder">{{ strtoupper(substr(Auth::user()->name,0,1)) }}</div>
                    <span>{{ Auth::user()->name }}</span>
                </div>
            </div>
        </div>
        <div class="admin-content">
            <div class="dash-cards">
                <a href="{{ route('kepala.petugas') }}" class="dash-card-dark">
                    <i class="fas fa-user-tie" style="color:#e74c3c;"></i>
                    <h4>Kelola Petugas</h4><p>Tambah dan kelola akun petugas</p>
                </a>
                <a href="{{ route('kepala.anggota') }}" class="dash-card-dark">
                    <i class="fas fa-users" style="color:#3498db;"></i>
                    <h4>Daftar Anggota</h4><p>Lihat seluruh data anggota</p>
                </a>
                <a href="{{ route('kepala.buku') }}" class="dash-card-dark">
                    <i class="fas fa-book" style="color:#27ae60;"></i>
                    <h4>Daftar Buku</h4><p>Kelola koleksi buku perpustakaan</p>
                </a>
            </div>
            <div class="dash-cards row2">
                <a href="{{ route('kepala.transaksi') }}" class="dash-card-dark">
                    <i class="fas fa-exchange-alt" style="color:#f39c12;"></i>
                    <h4>Transaksi</h4><p>Lihat data transaksi peminjaman</p>
                </a>
                <a href="{{ route('katalog') }}" class="dash-card-dark">
                    <i class="fas fa-list" style="color:#9b59b6;"></i>
                    <h4>Katalog Buku</h4><p>Lihat tampilan katalog publik</p>
                </a>
            </div>
        </div>
        <div class="admin-footer">
            <span>&copy; {{ date('Y') }} iPerpus</span>
        </div>
    </div>
</div>
</body>
</html>
