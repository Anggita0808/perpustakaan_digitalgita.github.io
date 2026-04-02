<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Katalog Buku - iPerpus</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/public.css') }}">
</head>
<body>
    <nav class="navbar-public">
        <a href="{{ route('welcome') }}" class="nav-brand"><i class="fas fa-book-open"></i> Perpustakaan</a>
        <div class="nav-links">
            <a href="{{ route('welcome') }}">Home</a>
            <a href="{{ route('katalog') }}" class="active">Katalog Buku</a>
        </div>
        <div class="nav-search">
            <i class="fas fa-search" style="font-size:12px;"></i>
            <input type="text" placeholder="Cari buku, artikel...">
        </div>
        <div class="nav-auth">
            @if (Route::has('login'))
                @auth
                    <a href="{{ route('dashboard') }}" class="btn-login">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="btn-login">Login</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="btn-register">Register</a>
                    @endif
                @endauth
            @endif
        </div>
    </nav>

    <div class="katalog-banner"><h1>Katalog Buku</h1></div>

    <section class="katalog-section">
        <h2>Koleksi Buku Digital</h2>
        <p class="sub">Jelajahi berbagai koleksi buku digital kami yang dapat kamu baca kapan saja.</p>
        <div class="buku-grid">
            @forelse ($bukus as $buku)
                <div class="buku-card">
                    <div class="buku-cover">
                        @if ($buku->cover)
                            <img src="{{ asset('storage/'.$buku->cover) }}" alt="{{ $buku->judul }}">
                        @else
                            <div class="buku-cover-placeholder">
                                <i class="fas fa-book"></i>
                                <span>{{ $buku->judul }}</span>
                            </div>
                        @endif
                    </div>
                    <div class="buku-info">
                        <h4>{{ $buku->judul }}</h4>
                        <p class="penulis">{{ $buku->penulis }}</p>
                        <div class="buku-footer">
                            <div class="rating">
                                @for ($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star" style="{{ $i > ($buku->rating ?? 0) ? 'color:#ddd;' : '' }}"></i>
                                @endfor
                            </div>
                            <a href="{{ auth()->check() ? '#' : route('register') }}" class="btn-pinjam">Pinjam</a>
                        </div>
                    </div>
                </div>
            @empty
                <div class="empty-state">
                    <i class="fas fa-book-open"></i>
                    <p>Belum ada buku tersedia. Petugas akan segera menambahkan koleksi.</p>
                </div>
            @endforelse
        </div>
    </section>

    <footer class="footer-public">
        <div class="footer-grid">
            <div class="footer-brand"><p>Ayo kunjungi <span>iPerpus!</span> Temukan buku favoritmu dan baca kapan saja</p></div>
            <div class="footer-col">
                <h5>Follow Us</h5>
                <ul>
                    <li><a href="#"><i class="fab fa-instagram"></i>Instagram</a></li>
                    <li><a href="#"><i class="fab fa-facebook"></i>Facebook</a></li>
                    <li><a href="#"><i class="fab fa-twitter"></i>Twitter</a></li>
                    <li><a href="#"><i class="fab fa-youtube"></i>Youtube</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h5>Hubungi Kami</h5>
                <ul>
                    <li><a href="#"><i class="fas fa-phone"></i>+62 812-3456-7890</a></li>
                    <li><a href="#"><i class="fas fa-envelope"></i>info@iperpus.com</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h5>Jam Operasional</h5>
                <ul>
                    <li><i class="fas fa-clock"></i>Senin - Jumat: 08.00 - 16.00</li>
                    <li><i class="fas fa-clock"></i>Sabtu: 08.00 - 12.00</li>
                    <li><i class="fas fa-clock"></i>Minggu: Tutup</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">&copy; {{ date('Y') }} iPerpus - Perpustakaan Digital | Hak Cipta Dilindungi</div>
    </footer>
</body>
</html>
