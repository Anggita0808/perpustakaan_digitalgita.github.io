<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perpustakaan Digital - Library</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #dde6f5; color: #333; }

        /* NAVBAR */
        .navbar {
            background: #5a7abf;
            border-bottom: 2px solid #3a5a9f;
            padding: 0 32px;
            display: flex;
            align-items: stretch;
        }
        .navbar-brand {
            font-size: 15px; font-weight: 700; color: #fff;
            padding: 12px 0; margin-right: 24px;
            text-decoration: none; border-right: 1px solid #3a5a9f;
            padding-right: 24px;
        }
        .navbar-menu { display: flex; align-items: stretch; flex: 1; }
        .navbar-menu a {
            font-size: 13px; color: #dde6f5; text-decoration: none;
            padding: 0 16px; display: flex; align-items: center;
            border-right: 1px solid #3a5a9f;
        }
        .navbar-menu a:hover, .navbar-menu a.active { background: #3a5a9f; color: #fff; }
        .navbar-auth { display: flex; align-items: center; gap: 8px; padding: 10px 0; }
        .navbar-auth a {
            font-size: 12px; padding: 5px 14px; text-decoration: none;
            border: 1px solid #fff; color: #fff;
        }
        .navbar-auth a:hover { background: #fff; color: #5a7abf; }
        .navbar-auth a.btn-masuk { background: #fff; color: #5a7abf; }
        .navbar-auth a.btn-masuk:hover { background: #dde6f5; }

        /* WRAPPER */
        .page-wrap { max-width: 960px; margin: 0 auto; padding: 24px 20px; }

        /* HEADER BOX */
        .header-box {
            background: #fff;
            border: 1px solid #b8c8f0;
            border-left: 4px solid #5a7abf;
            padding: 20px 24px;
            margin-bottom: 20px;
        }
        .header-box h1 { font-size: 18px; font-weight: 700; color: #1a2a5e; margin-bottom: 6px; }
        .header-box p  { font-size: 13px; color: #555; line-height: 1.7; margin-bottom: 12px; }
        .header-box a  { display: inline-block; padding: 7px 20px; background: #5a7abf; color: #fff; font-size: 13px; font-weight: 600; text-decoration: none; border: 1px solid #3a5a9f; }
        .header-box a:hover { background: #3a5a9f; }

        /* INFO TABLE */
        .section-title { font-size: 14px; font-weight: 700; color: #1a2a5e; margin-bottom: 10px; border-bottom: 2px solid #b8c8f0; padding-bottom: 6px; }
        .info-table { width: 100%; border-collapse: collapse; font-size: 13px; margin-bottom: 20px; }
        .info-table th { background: #5a7abf; color: #fff; padding: 9px 14px; text-align: left; border: 1px solid #3a5a9f; }
        .info-table td { padding: 9px 14px; border: 1px solid #b8c8f0; background: #fff; vertical-align: top; }
        .info-table tr:nth-child(even) td { background: #eef3fc; }

        /* FOOTER */
        .footer {
            background: #1a2a5e;
            border-top: 2px solid #3a5a9f;
            padding: 16px 32px;
            margin-top: 32px;
        }
        .footer-inner { max-width: 960px; margin: 0 auto; display: flex; justify-content: space-between; align-items: flex-start; gap: 32px; }
        .footer-col h5 { font-size: 13px; font-weight: 600; color: #fff; margin-bottom: 8px; border-bottom: 1px solid #3a5a9f; padding-bottom: 4px; }
        .footer-col p, .footer-col li { font-size: 12px; color: #aaa; line-height: 1.8; list-style: none; }
        .footer-bottom { background: #5a7abf; padding: 8px 32px; text-align: center; font-size: 12px; color: #fff; }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="{{ route('welcome') }}" class="navbar-brand">[PERPUS] Library</a>
        <div class="navbar-menu">
            <a href="{{ route('welcome') }}" class="active">Beranda</a>
            <a href="{{ route('katalog') }}">Katalog Buku</a>
        </div>
        <div class="navbar-auth">
            @auth
                <a href="{{ route('dashboard') }}" class="btn-masuk">Dashboard</a>
            @else
                <a href="{{ route('login') }}">Login</a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}" class="btn-masuk">Daftar</a>
                @endif
            @endauth
        </div>
    </nav>

    <div class="page-wrap">

        <div class="header-box">
            <h1>Sistem Perpustakaan Digital</h1>
            <p>Layanan peminjaman buku, pengelolaan koleksi, dan manajemen anggota. Silakan login untuk mengakses.</p>
            <a href="{{ route('login') }}">Login</a>
            &nbsp;
            @if (Route::has('register'))
                <a href="{{ route('register') }}" style="background:#eef3fc;color:#5a7abf;border:1px solid #5a7abf;">Daftar</a>
            @endif
        </div>

        <p class="section-title">Fitur Sistem</p>
        <table class="info-table">
            <thead>
                <tr>
                    <th style="width:30%;">Fitur</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><strong>Peminjaman Buku</strong></td>
                    <td>Ajukan pinjaman online, tunggu konfirmasi petugas.</td>
                </tr>
                <tr>
                    <td><strong>Pengembalian Buku</strong></td>
                    <td>Pengembalian via sistem, denda otomatis jika terlambat.</td>
                </tr>
                <tr>
                    <td><strong>Katalog Buku</strong></td>
                    <td>Lihat koleksi buku yang tersedia untuk umum.</td>
                </tr>
                <tr>
                    <td><strong>Manajemen Anggota</strong></td>
                    <td>Kelola data anggota, petugas, dan transaksi.</td>
                </tr>
                <tr>
                    <td><strong>Notifikasi Denda</strong></td>
                    <td>Notifikasi otomatis jika ada denda keterlambatan.</td>
                </tr>
            </tbody>
        </table>

        <p class="section-title">Jam Operasional</p>
        <table class="info-table">
            <thead>
                <tr>
                    <th>Hari</th>
                    <th>Jam Buka</th>
                    <th>Jam Tutup</th>
                    <th>Ket.</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Senin - Jumat</td>
                    <td>08.00 WIB</td>
                    <td>16.00 WIB</td>
                    <td>Normal</td>
                </tr>
                <tr>
                    <td>Sabtu</td>
                    <td>08.00 WIB</td>
                    <td>12.00 WIB</td>
                    <td>Setengah hari</td>
                </tr>
                <tr>
                    <td>Minggu</td>
                    <td>-</td>
                    <td>-</td>
                    <td>Tutup</td>
                </tr>
            </tbody>
        </table>

    </div>

    <footer class="footer">
        <div class="footer-inner">
            <div class="footer-col" style="flex:2;">
                <h5>Perpustakaan Digital</h5>
                <p>Layanan peminjaman buku secara online.</p>
            </div>
            <div class="footer-col">
                <h5>Kontak</h5>
                <ul>
                    <li>Telp : +62 812-3456-7890</li>
                    <li>Email : info@Library.com</li>
                </ul>
            </div>
            <div class="footer-col">
                <h5>Tautan</h5>
                <ul>
                    <li><a href="{{ route('welcome') }}" style="color:#aaa;text-decoration:none;">Beranda</a></li>
                    <li><a href="{{ route('katalog') }}" style="color:#aaa;text-decoration:none;">Katalog Buku</a></li>
                    <li><a href="{{ route('login') }}" style="color:#aaa;text-decoration:none;">Login</a></li>
                </ul>
            </div>
        </div>
    </footer>
    <div class="footer-bottom">&copy; {{ date('Y') }} Library - Sistem Manajemen Perpustakaan Digital</div>

</body>
</html>
