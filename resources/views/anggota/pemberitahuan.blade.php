<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pemberitahuan - Library</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/anggota.css') }}">
</head>
<body>
    <nav class="navbar-admin">
        <div class="nav-brand">[PERPUS] Library</div>
        <div class="nav-right">
            <span>{{ Auth::user()->name }} | Anggota</span>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </nav>

    <div style="max-width:860px;margin:24px auto;padding:0 20px;">
        <h3 style="font-size:15px;font-weight:700;color:#1a2a5e;margin-bottom:12px;border-bottom:2px solid #b8c8f0;padding-bottom:6px;">
            Daftar Pemberitahuan
        </h3>

        <table style="width:100%;border-collapse:collapse;font-size:13px;margin-bottom:16px;">
            <thead>
                <tr style="background:#5a7abf;color:#fff;">
                    <th style="padding:9px 12px;border:1px solid #3a5a9f;text-align:left;">No</th>
                    <th style="padding:9px 12px;border:1px solid #3a5a9f;text-align:left;">Tipe</th>
                    <th style="padding:9px 12px;border:1px solid #3a5a9f;text-align:left;">Pesan</th>
                    <th style="padding:9px 12px;border:1px solid #3a5a9f;text-align:left;">Status</th>
                    <th style="padding:9px 12px;border:1px solid #3a5a9f;text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($notifs as $i => $n)
                <tr style="background:{{ $n->dibaca ? '#f5f5f5' : ($i%2==0?'#fff':'#eef3fc') }};{{ $n->dibaca ? 'opacity:0.75;' : '' }}">
                    <td style="padding:9px 12px;border:1px solid #b8c8f0;">{{ $i+1 }}</td>
                    <td style="padding:9px 12px;border:1px solid #b8c8f0;font-weight:600;text-transform:capitalize;">{{ $n->tipe }}</td>
                    <td style="padding:9px 12px;border:1px solid #b8c8f0;">
                        @if ($n->tipe === 'dipinjam')
                            Peminjaman buku kamu telah dikonfirmasi.
                        @elseif ($n->tipe === 'denda')
                            <span style="color:#c0392b;">Pengembalian buku kamu telat, kamu dikenakan denda.</span>
                        @elseif ($n->tipe === 'kembali')
                            Pengembalian buku kamu berhasil, terima kasih!
                        @elseif ($n->tipe === 'reminder')
                            Reminder: Batas pengembalian buku kamu besok.
                        @else
                            {{ $n->pesan ?? '-' }}
                        @endif
                    </td>
                    <td style="padding:9px 12px;border:1px solid #b8c8f0;">
                        @if($n->dibaca)
                            <span style="color:#888;">Sudah dibaca</span>
                        @else
                            <span style="color:#5a7abf;font-weight:600;">Belum dibaca</span>
                        @endif
                    </td>
                    <td style="padding:9px 12px;border:1px solid #b8c8f0;text-align:center;">
                        <a href="{{ route('anggota.notif.lihat', $n->id) }}" class="btn-register">Lihat Detail</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" style="padding:16px;text-align:center;color:#aaa;border:1px solid #b8c8f0;">Belum ada pemberitahuan.</td></tr>
                @endforelse
            </tbody>
        </table>

        <a href="{{ route('anggota.dashboard') }}" class="btn-login">&laquo; Kembali ke Dashboard</a>
    </div>
</body>
</html>
