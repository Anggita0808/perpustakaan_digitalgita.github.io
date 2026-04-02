<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pemberitahuan - iPerpus</title>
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

    <div class="notif-wrap">

        @forelse ($notifs as $n)
            <div class="notif-item {{ $n->dibaca ? 'dibaca' : '' }}">
                <div class="notif-icon {{ $n->tipe === 'denda' ? 'notif-icon-red' : 'notif-icon-green' }}">
                    <i class="fas fa-bell"></i>
                </div>
                <div class="notif-text">
                    @if ($n->tipe === 'dipinjam')
                        Peminjaman buku kamu telah dikonfirmasi.
                    @elseif ($n->tipe === 'denda')
                        <span style="color:#e74c3c;">Pengembalian buku kamu telat, kamu dikenakan denda.</span>
                    @elseif ($n->tipe === 'kembali')
                        Pengembalian buku kamu berhasil, terima kasih!
                    @elseif ($n->tipe === 'reminder')
                        Reminder: Batas pengembalian buku kamu besok.
                    @endif
                </div>
                <a href="{{ route('anggota.notif.lihat', $n->id) }}" class="notif-lihat">Lihat Detail</a>
            </div>
        @empty
            <div class="notif-empty">
                <i class="fas fa-bell-slash"></i>
                <p>Belum ada pemberitahuan.</p>
            </div>
        @endforelse

        <div style="margin-top:20px;">
            <a href="{{ route('anggota.dashboard') }}" class="db-back">← Kembali ke Dashboard</a>
        </div>
    </div>
</body>
</html>
