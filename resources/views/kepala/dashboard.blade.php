<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Kepala Perpustakaan</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dark.css') }}">
    <style>
        .stat-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .stat-table td { border: 1px solid #b8c8f0; padding: 14px 18px; background: #fff; font-size: 13px; width: 25%; text-align: center; vertical-align: middle; }
        .stat-table td .stat-num { font-size: 28px; font-weight: 700; color: #1a2a5e; display: block; }
        .stat-table td .stat-label { font-size: 12px; color: #666; margin-top: 4px; display: block; }
        .stat-table td:nth-child(even) { background: #eef3fc; }
    </style>
</head>
<body>
<div class="admin-layout">
    @include('partials.sidebar-kepala')
    <div class="admin-main">
        <div class="topbar">
            <span class="topbar-title">Dashboard Kepala Perpustakaan</span>
            <div class="topbar-right">
                <span>{{ Auth::user()->name }} | Kepala Perpustakaan</span>
            </div>
        </div>
        <div class="admin-content">

            <div style="background:#eef3fc;border:1px solid #b8c8f0;border-left:4px solid #5a7abf;padding:10px 16px;margin-bottom:18px;font-size:13px;color:#333;">
                Selamat datang, <strong>{{ Auth::user()->name }}</strong>. Anda login sebagai <strong>Kepala Perpustakaan</strong>.
            </div>

            <p style="font-size:13px;font-weight:700;color:#1a2a5e;margin-bottom:8px;border-bottom:2px solid #b8c8f0;padding-bottom:5px;">Ringkasan Data</p>
            <table class="stat-table">
                <tr>
                    <td>
                        <span class="stat-num">{{ $totalAnggota }}</span>
                        <span class="stat-label">Total Anggota</span>
                    </td>
                    <td>
                        <span class="stat-num">{{ $totalBuku }}</span>
                        <span class="stat-label">Total Buku</span>
                    </td>
                    <td>
                        <span class="stat-num">{{ $totalDipinjam }}</span>
                        <span class="stat-label">Buku Dipinjam</span>
                    </td>
                    <td>
                        <span class="stat-num">{{ $totalPetugas }}</span>
                        <span class="stat-label">Total Petugas</span>
                    </td>
                </tr>
            </table>

            <p style="font-size:13px;font-weight:700;color:#1a2a5e;margin-bottom:8px;border-bottom:2px solid #b8c8f0;padding-bottom:5px;">Menu Utama</p>
            <table style="width:100%;border-collapse:collapse;font-size:13px;margin-bottom:20px;">
                <thead>
                    <tr style="background:#5a7abf;color:#fff;">
                        <th style="padding:9px 14px;border:1px solid #3a5a9f;text-align:left;">No</th>
                        <th style="padding:9px 14px;border:1px solid #3a5a9f;text-align:left;">Menu</th>
                        <th style="padding:9px 14px;border:1px solid #3a5a9f;text-align:left;">Keterangan</th>
                        <th style="padding:9px 14px;border:1px solid #3a5a9f;text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr style="background:#fff;">
                        <td style="padding:9px 14px;border:1px solid #b8c8f0;">1</td>
                        <td style="padding:9px 14px;border:1px solid #b8c8f0;font-weight:600;">Kelola Petugas</td>
                        <td style="padding:9px 14px;border:1px solid #b8c8f0;">Tambah dan kelola akun petugas perpustakaan</td>
                        <td style="padding:9px 14px;border:1px solid #b8c8f0;text-align:center;"><a href="{{ route('kepala.petugas') }}" class="btn-dark-primary">Buka</a></td>
                    </tr>
                    <tr style="background:#eef3fc;">
                        <td style="padding:9px 14px;border:1px solid #b8c8f0;">2</td>
                        <td style="padding:9px 14px;border:1px solid #b8c8f0;font-weight:600;">Data Anggota</td>
                        <td style="padding:9px 14px;border:1px solid #b8c8f0;">Lihat dan kelola seluruh data anggota</td>
                        <td style="padding:9px 14px;border:1px solid #b8c8f0;text-align:center;"><a href="{{ route('kepala.anggota') }}" class="btn-dark-primary">Buka</a></td>
                    </tr>
                    <tr style="background:#fff;">
                        <td style="padding:9px 14px;border:1px solid #b8c8f0;">3</td>
                        <td style="padding:9px 14px;border:1px solid #b8c8f0;font-weight:600;">Daftar Buku</td>
                        <td style="padding:9px 14px;border:1px solid #b8c8f0;">Kelola koleksi buku perpustakaan</td>
                        <td style="padding:9px 14px;border:1px solid #b8c8f0;text-align:center;"><a href="{{ route('kepala.buku') }}" class="btn-dark-primary">Buka</a></td>
                    </tr>
                    <tr style="background:#eef3fc;">
                        <td style="padding:9px 14px;border:1px solid #b8c8f0;">4</td>
                        <td style="padding:9px 14px;border:1px solid #b8c8f0;font-weight:600;">Transaksi</td>
                        <td style="padding:9px 14px;border:1px solid #b8c8f0;">Lihat seluruh data transaksi peminjaman dan pengembalian</td>
                        <td style="padding:9px 14px;border:1px solid #b8c8f0;text-align:center;"><a href="{{ route('kepala.transaksi') }}" class="btn-dark-primary">Buka</a></td>
                    </tr>
                    <tr style="background:#fff;">
                        <td style="padding:9px 14px;border:1px solid #b8c8f0;">5</td>
                        <td style="padding:9px 14px;border:1px solid #b8c8f0;font-weight:600;">Katalog Buku</td>
                        <td style="padding:9px 14px;border:1px solid #b8c8f0;">Lihat tampilan katalog buku publik</td>
                        <td style="padding:9px 14px;border:1px solid #b8c8f0;text-align:center;"><a href="{{ route('katalog') }}" class="btn-dark-primary">Buka</a></td>
                    </tr>
                </tbody>
            </table>

        </div>
</div>
</div>
</body>
</html>
