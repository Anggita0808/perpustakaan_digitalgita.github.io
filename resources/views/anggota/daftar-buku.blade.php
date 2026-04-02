<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Buku - iPerpus</title>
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

    <div class="daftar-buku-wrap">

        {{-- HEADER CARI --}}
        <div class="db-header">
            <h2><i class="fas fa-search"></i> Cari Buku</h2>
        </div>

        <form method="GET" action="{{ route('anggota.daftar.buku') }}" class="db-search-wrap">
            <input type="text" name="cari" value="{{ request('cari') }}"
                placeholder="Cari buku berdasarkan judul atau penulis...">
        </form>

        {{-- GRID BUKU --}}
        <div class="db-grid">
            @forelse ($bukus as $buku)
                <div class="db-card">
                    <div class="db-cover">
                        @if ($buku->cover)
                            <img src="{{ asset('storage/'.$buku->cover) }}" alt="{{ $buku->judul }}">
                        @else
                            <div class="db-cover-placeholder">
                                <i class="fas fa-book"></i>
                            </div>
                        @endif
                    </div>
                    <div class="db-info">
                        <h4>{{ $buku->judul }}</h4>
                        <p>{{ $buku->penulis }}</p>
                        <a href="{{ route('anggota.buku.detail', $buku->id) }}" class="btn-pinjam-buku">Pinjam Buku</a>
                    </div>
                </div>
            @empty
                <div class="db-empty">
                    <i class="fas fa-book-open"></i>
                    <p>Belum ada buku tersedia.</p>
                </div>
            @endforelse
        </div>

        <div style="margin-top:20px;">
            <a href="{{ route('anggota.dashboard') }}" class="db-back">← Kembali ke Dashboard</a>
        </div>
    </div>
</body>
</html>
