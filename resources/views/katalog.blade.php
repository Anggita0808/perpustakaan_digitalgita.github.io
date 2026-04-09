<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Katalog Buku - Library</title>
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
            padding: 12px 24px 12px 0; margin-right: 0;
            text-decoration: none; border-right: 1px solid #3a5a9f;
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

        .page-wrap { max-width: 960px; margin: 0 auto; padding: 24px 20px; }

        .page-header {
            background: #5a7abf;
            color: #fff;
            padding: 12px 20px;
            margin-bottom: 16px;
            border: 1px solid #3a5a9f;
        }
        .page-header h1 { font-size: 16px; font-weight: 700; }

        .search-bar { display: flex; gap: 8px; margin-bottom: 16px; }
        .search-bar input {
            flex: 1; padding: 8px 12px; border: 1px solid #b8c8f0;
            font-family: 'Poppins', sans-serif; font-size: 13px; background: #fff; outline: none;
        }
        .search-bar input:focus { border-color: #5a7abf; }
        .search-bar button {
            padding: 8px 20px; background: #5a7abf; color: #fff;
            border: 1px solid #3a5a9f; font-family: 'Poppins', sans-serif;
            font-size: 13px; font-weight: 600; cursor: pointer;
        }
        .search-bar button:hover { background: #3a5a9f; }

        .buku-table { width: 100%; border-collapse: collapse; font-size: 13px; }
        .buku-table th { background: #5a7abf; color: #fff; padding: 9px 14px; text-align: left; border: 1px solid #3a5a9f; }
        .buku-table td { padding: 9px 14px; border: 1px solid #b8c8f0; background: #fff; vertical-align: middle; }
        .buku-table tr:nth-child(even) td { background: #eef3fc; }
        .buku-table tr:hover td { background: #dde6f5; }

        .btn-pinjam {
            padding: 4px 14px; background: #5a7abf; color: #fff;
            border: 1px solid #3a5a9f; font-size: 12px; font-weight: 600;
            text-decoration: none; font-family: 'Poppins', sans-serif;
            display: inline-block;
        }
        .btn-pinjam:hover { background: #3a5a9f; }

        .empty-row td { text-align: center; color: #aaa; padding: 24px; }

        .footer {
            background: #1a2a5e;
            border-top: 2px solid #3a5a9f;
            padding: 16px 32px;
            margin-top: 32px;
        }
        .footer-inner { max-width: 960px; margin: 0 auto; display: flex; justify-content: space-between; gap: 32px; }
        .footer-col h5 { font-size: 13px; font-weight: 600; color: #fff; margin-bottom: 8px; border-bottom: 1px solid #3a5a9f; padding-bottom: 4px; }
        .footer-col p, .footer-col li { font-size: 12px; color: #aaa; line-height: 1.8; list-style: none; }
        .footer-bottom { background: #5a7abf; padding: 8px 32px; text-align: center; font-size: 12px; color: #fff; }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="{{ route('welcome') }}" class="navbar-brand">[PERPUS] Library</a>
        <div class="navbar-menu">
            <a href="{{ route('welcome') }}">Beranda</a>
            <a href="{{ route('katalog') }}" class="active">Katalog Buku</a>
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

        <div class="page-header">
            <h1>Katalog Buku Perpustakaan</h1>
        </div>

        <form method="GET" action="{{ route('katalog') }}" class="search-bar">
            <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari judul buku atau nama penulis...">
            <button type="submit">Cari</button>
        </form>

        <table class="buku-table">
            <thead>
                <tr>
                    <th style="width:40px;">No</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Tahun Terbit</th>
                    <th style="width:60px;">Stok</th>
                    <th style="width:100px;text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bukus as $i => $buku)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td><strong>{{ $buku->judul }}</strong></td>
                    <td>{{ $buku->penulis }}</td>
                    <td>{{ $buku->tahun_terbit }}</td>
                    <td>{{ $buku->stok }}</td>
                    <td style="text-align:center;">
                        @auth
                            <a href="{{ route('anggota.buku.detail', $buku->id) }}" class="btn-pinjam">Pinjam</a>
                        @else
                            <a href="{{ route('register') }}" class="btn-pinjam">Daftar</a>
                        @endauth
                    </td>
                </tr>
                @empty
                <tr class="empty-row">
                    <td colspan="6">Belum ada buku tersedia dalam katalog.</td>
                </tr>
                @endforelse
            </tbody>
        </table>

    </div>

    <footer class="footer">
        <div class="footer-inner">
            <div class="footer-col" style="flex:2;">
                <h5>Perpustakaan Digital Library</h5>
                <p>Sistem Manajemen Perpustakaan Digital yang menyediakan layanan peminjaman buku secara online.</p>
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
