<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Perpustakaan Digital - iPerpus</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/public.css') }}">
</head>
<body>
    <nav class="navbar-public">
        <a href="#" class="nav-brand"><i class="fas fa-book-open"></i> Perpustakaan</a>
        <div class="nav-links">
            <a href="#" class="active">Home</a>
            <a href="{{ route('katalog') }}">Katalog Buku</a>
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

    <section class="hero">
        <div class="hero-img">
            <i class="fas fa-book-open hero-icon"></i>
        </div>
        <div class="hero-content">
            <h1>Perpustakaan Digital<br>Platform iPerpus</h1>
            <p>Akses ribuan buku digital, jurnal, dan artikel ilmiah kapan saja dan di mana saja. Temukan pengetahuan tanpa batas bersama kami.</p>
            <div class="hero-buttons">
                <a href="{{ route('login') }}" class="btn-primary">Mulai Sekarang</a>
            </div>
        </div>
    </section>

    <section class="section-about">
        <h2 class="section-title">Apa itu Perpustakaan digital iPerpus ?</h2>
        <p class="section-subtitle">Kami hadir untuk memudahkan akses buku, jurnal, dan artikel ilmiah bagi semua kalangan.</p>
        <div class="about-content">
            <div class="about-img">
                <div class="about-icon-wrap">
                    <i class="fas fa-book-open"></i>
                    <div class="icon-row">
                        <i class="fas fa-bookmark"></i>
                        <i class="fas fa-graduation-cap"></i>
                        <i class="fas fa-scroll"></i>
                    </div>
                </div>
            </div>
            <div class="about-cards">
                <div class="about-card">Perpustakaan Digital Platform iPerpus merupakan penyedia jasa perpustakaan digital yang menyediakan berbagai koleksi buku, jurnal, dan artikel ilmiah yang dapat diakses kapan saja dan di mana saja.</div>
                <div class="about-card">iPerpus adalah platform perpustakaan digital dengan koleksi buku dan sumber pengetahuan terlengkap yang dapat diakses dengan mudah. Daftar sekarang dan mulai membaca buku favorit Anda di mana saja.</div>
            </div>
        </div>
    </section>

    <section class="section-features">
        <h2 class="section-title">Fitur Unggulan Kami</h2>
        <p class="section-subtitle">Platform digital iPerpus menggunakan teknologi terkini untuk kemudahan penggunaan.</p>
        <div class="features-grid">
            <div class="feature-card"><h4>Koleksi Buku Digital</h4><p>Ribuan judul buku digital tersedia untuk dibaca kapan saja dan di mana saja tanpa batas waktu akses.</p></div>
            <div class="feature-card"><h4>Tampilan Perpustakaan Digital</h4><p>Tampilan iPerpus didesain modern dan mudah digunakan oleh semua kalangan pengguna.</p></div>
            <div class="feature-card"><h4>Akses Kapan Saja</h4><p>Akses koleksi digital kapan saja, di mana saja dengan tampilan yang responsif dan mudah digunakan.</p></div>
            <div class="feature-card"><h4>Manajemen Akun</h4><p>Dilengkapi fitur manajemen akun yang lengkap untuk kemudahan pengelolaan koleksi pribadi Anda.</p></div>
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
