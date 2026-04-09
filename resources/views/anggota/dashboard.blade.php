<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - Anggota</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #dde6f5; color: #333; }

        .navbar {
            background: #5a7abf;
            border-bottom: 2px solid #3a5a9f;
            padding: 0 32px;
            display: flex;
            align-items: stretch;
        }
        .navbar-brand {
            font-size: 15px; font-weight: 700; color: #fff;
            padding: 12px 24px 12px 0;
            text-decoration: none; border-right: 1px solid #3a5a9f;
        }
        .navbar-menu { display: flex; align-items: stretch; flex: 1; }
        .navbar-menu a {
            font-size: 13px; color: #dde6f5; text-decoration: none;
            padding: 0 16px; display: flex; align-items: center;
            border-right: 1px solid #3a5a9f;
        }
        .navbar-menu a:hover, .navbar-menu a.active { background: #3a5a9f; color: #fff; }
        .navbar-right { display: flex; align-items: center; gap: 12px; padding: 10px 0; font-size: 13px; color: #fff; }
        .btn-logout {
            padding: 5px 14px; background: #fff; color: #5a7abf;
            border: none; font-family: 'Poppins', sans-serif; font-size: 12px;
            font-weight: 600; cursor: pointer;
        }
        .btn-logout:hover { background: #dde6f5; }

        .page-wrap { max-width: 900px; margin: 0 auto; padding: 24px 20px; }

        .welcome-box {
            background: #fff;
            border: 1px solid #b8c8f0;
            border-left: 4px solid #5a7abf;
            padding: 12px 18px;
            margin-bottom: 18px;
            font-size: 13px;
            color: #333;
        }

        .section-title { font-size: 13px; font-weight: 700; color: #1a2a5e; margin-bottom: 8px; border-bottom: 2px solid #b8c8f0; padding-bottom: 5px; }

        .stat-table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        .stat-table td { border: 1px solid #b8c8f0; padding: 14px 18px; background: #fff; font-size: 13px; width: 33.33%; text-align: center; }
        .stat-table td .stat-num { font-size: 26px; font-weight: 700; color: #1a2a5e; display: block; }
        .stat-table td .stat-label { font-size: 12px; color: #666; margin-top: 4px; display: block; }
        .stat-table td:nth-child(even) { background: #eef3fc; }

        .menu-table { width: 100%; border-collapse: collapse; font-size: 13px; }
        .menu-table th { background: #5a7abf; color: #fff; padding: 9px 14px; text-align: left; border: 1px solid #3a5a9f; }
        .menu-table td { padding: 9px 14px; border: 1px solid #b8c8f0; background: #fff; }
        .menu-table tr:nth-child(even) td { background: #eef3fc; }
        .btn-buka {
            padding: 5px 16px; background: #5a7abf; color: #fff;
            border: 1px solid #3a5a9f; font-size: 12px; font-weight: 600;
            text-decoration: none; font-family: 'Poppins', sans-serif;
            display: inline-block;
        }
        .btn-buka:hover { background: #3a5a9f; }

        .footer-bar {
            background: #1a2a5e; border-top: 2px solid #3a5a9f;
            padding: 10px 32px; text-align: center;
            font-size: 12px; color: #aaa; margin-top: 32px;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="#" class="navbar-brand">[PERPUS] Library</a>
        <div class="navbar-menu">
            <a href="{{ route('anggota.dashboard') }}" class="active">Dashboard</a>
            <a href="{{ route('katalog') }}">Katalog Buku</a>
            <a href="{{ route('anggota.pinjaman.saya') }}">Pinjaman Saya</a>
            <a href="{{ route('anggota.pemberitahuan') }}">Pemberitahuan</a>
            <a href="{{ route('anggota.profil') }}">Profil</a>
        </div>
        <div class="navbar-right">
            <span>{{ Auth::user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </nav>

    <div class="page-wrap">

        <div class="welcome-box">
            Selamat datang, <strong>{{ Auth::user()->name }}</strong>. Anda login sebagai <strong>Anggota Perpustakaan</strong>.
        </div>

        <p class="section-title">Ringkasan Pinjaman Saya</p>
        <table class="stat-table" style="margin-bottom:20px;">
            <tr>
                <td>
                    <span class="stat-num">{{ $sedangDipinjam }}</span>
                    <span class="stat-label">Sedang Dipinjam</span>
                </td>
                <td>
                    <span class="stat-num">{{ $pengajuanPending }}</span>
                    <span class="stat-label">Pengajuan Pending</span>
                </td>
                <td>
                    <span class="stat-num">{{ $totalDikembalikan }}</span>
                    <span class="stat-label">Total Dikembalikan</span>
                </td>
            </tr>
        </table>

        <p class="section-title">Menu Layanan</p>
        <table class="menu-table">
            <thead>
                <tr>
                    <th style="width:40px;">No</th>
                    <th>Menu</th>
                    <th>Keterangan</th>
                    <th style="width:100px;text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td><strong>Katalog Buku</strong></td>
                    <td>Jelajahi seluruh koleksi buku yang tersedia di perpustakaan</td>
                    <td style="text-align:center;"><a href="{{ route('katalog') }}" class="btn-buka">Buka</a></td>
                </tr>
                <tr>
                    <td>2</td>
                    <td><strong>Daftar Buku</strong></td>
                    <td>Lihat semua koleksi buku dan ajukan peminjaman</td>
                    <td style="text-align:center;"><a href="{{ route('anggota.daftar.buku') }}" class="btn-buka">Buka</a></td>
                </tr>
                <tr>
                    <td>3</td>
                    <td><strong>Pinjaman Saya</strong></td>
                    <td>Lihat daftar buku yang sedang dipinjam dan riwayat pengembalian</td>
                    <td style="text-align:center;"><a href="{{ route('anggota.pinjaman.saya') }}" class="btn-buka">Buka</a></td>
                </tr>
                <tr>
                    <td>4</td>
                    <td><strong>Pemberitahuan</strong></td>
                    <td>Lihat notifikasi denda dan informasi peminjaman</td>
                    <td style="text-align:center;"><a href="{{ route('anggota.pemberitahuan') }}" class="btn-buka">Buka</a></td>
                </tr>
                <tr>
                    <td>5</td>
                    <td><strong>Profil Saya</strong></td>
                    <td>Lihat dan perbarui data profil akun anggota</td>
                    <td style="text-align:center;"><a href="{{ route('anggota.profil') }}" class="btn-buka">Buka</a></td>
                </tr>
            </tbody>
        </table>

    </div>

    <div class="footer-bar">&copy; {{ date('Y') }} Library - Sistem Manajemen Perpustakaan Digital</div>

</body>
</html>
