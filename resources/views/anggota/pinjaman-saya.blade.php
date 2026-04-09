<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pinjaman Saya - Library</title>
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

    <div style="max-width:960px;margin:24px auto;padding:0 20px;">
        @if(session('success'))<div class="alert-success" style="margin-bottom:14px;">{{ session('success') }}</div>@endif

        <h3 style="font-size:15px;font-weight:700;color:#1a2a5e;margin-bottom:12px;border-bottom:2px solid #b8c8f0;padding-bottom:6px;">
            Pinjaman Aktif
        </h3>
        <table style="width:100%;border-collapse:collapse;font-size:13px;margin-bottom:24px;">
            <thead>
                <tr style="background:#5a7abf;color:#fff;">
                    <th style="padding:9px 12px;border:1px solid #3a5a9f;text-align:left;">No</th>
                    <th style="padding:9px 12px;border:1px solid #3a5a9f;text-align:left;">Judul Buku</th>
                    <th style="padding:9px 12px;border:1px solid #3a5a9f;text-align:left;">Tanggal Pinjam</th>
                    <th style="padding:9px 12px;border:1px solid #3a5a9f;text-align:left;">Jatuh Tempo</th>
                    <th style="padding:9px 12px;border:1px solid #3a5a9f;text-align:left;">Status</th>
                    <th style="padding:9px 12px;border:1px solid #3a5a9f;text-align:left;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($aktif as $i => $p)
                <tr style="background:{{ $i%2==0?'#fff':'#eef3fc' }};">
                    <td style="padding:9px 12px;border:1px solid #b8c8f0;">{{ $i+1 }}</td>
                    <td style="padding:9px 12px;border:1px solid #b8c8f0;">{{ $p->buku->judul ?? '-' }}</td>
                    <td style="padding:9px 12px;border:1px solid #b8c8f0;">{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d/m/Y') }}</td>
                    <td style="padding:9px 12px;border:1px solid #b8c8f0;">{{ $p->tanggal_jatuh_tempo ? \Carbon\Carbon::parse($p->tanggal_jatuh_tempo)->format('d/m/Y') : '-' }}</td>
                    <td style="padding:9px 12px;border:1px solid #b8c8f0;">
                        @if ($p->status === 'Dipinjam')
                            <span class="badge-pinjam-aktif">Dipinjam</span>
                        @elseif ($p->status === 'Menunggu Konfirmasi')
                            <span class="badge-pinjam-pending">Menunggu Konfirmasi</span>
                        @else
                            <span class="badge-pinjam-pending">Pending</span>
                        @endif
                    </td>
                    <td style="padding:9px 12px;border:1px solid #b8c8f0;">
                        @if ($p->status === 'Dipinjam')
                            <form method="POST" action="{{ route('anggota.pinjaman.kembalikan', $p->id) }}" onsubmit="return confirm('Kembalikan buku ini?')">
                                @csrf
                                <button type="submit" class="badge-aksi-kembalikan" style="border:none;cursor:pointer;font-family:inherit;">Kembalikan</button>
                            </form>
                        @elseif ($p->status === 'Menunggu Konfirmasi')
                            <span class="badge-aksi-menunggu">Menunggu Petugas</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" style="padding:16px;text-align:center;color:#aaa;border:1px solid #b8c8f0;">Tidak ada pinjaman aktif.</td></tr>
                @endforelse
            </tbody>
        </table>

        <h3 style="font-size:15px;font-weight:700;color:#1a2a5e;margin-bottom:12px;border-bottom:2px solid #b8c8f0;padding-bottom:6px;">
            Riwayat Pengembalian
        </h3>
        <table style="width:100%;border-collapse:collapse;font-size:13px;margin-bottom:20px;">
            <thead>
                <tr style="background:#5a7abf;color:#fff;">
                    <th style="padding:9px 12px;border:1px solid #3a5a9f;text-align:left;">No</th>
                    <th style="padding:9px 12px;border:1px solid #3a5a9f;text-align:left;">Judul Buku</th>
                    <th style="padding:9px 12px;border:1px solid #3a5a9f;text-align:left;">Tanggal Pinjam</th>
                    <th style="padding:9px 12px;border:1px solid #3a5a9f;text-align:left;">Jatuh Tempo</th>
                    <th style="padding:9px 12px;border:1px solid #3a5a9f;text-align:left;">Denda</th>
                    <th style="padding:9px 12px;border:1px solid #3a5a9f;text-align:left;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($dikembalikan as $i => $d)
                <tr style="background:{{ $i%2==0?'#fff':'#eef3fc' }};">
                    <td style="padding:9px 12px;border:1px solid #b8c8f0;">{{ $i+1 }}</td>
                    <td style="padding:9px 12px;border:1px solid #b8c8f0;">{{ $d->buku->judul ?? '-' }}</td>
                    <td style="padding:9px 12px;border:1px solid #b8c8f0;">{{ \Carbon\Carbon::parse($d->tanggal_pinjam)->format('d/m/Y') }}</td>
                    <td style="padding:9px 12px;border:1px solid #b8c8f0;">{{ $d->tanggal_jatuh_tempo ? \Carbon\Carbon::parse($d->tanggal_jatuh_tempo)->format('d/m/Y') : '-' }}</td>
                    <td style="padding:9px 12px;border:1px solid #b8c8f0;">
                        @if($d->total_denda > 0)
                            <span style="color:#c0392b;font-weight:700;">Rp {{ number_format($d->total_denda,0,',','.') }}</span>
                            <br><small style="color:{{ $d->status_denda==='Belum Lunas'?'#c0392b':'#2e7d32' }};">{{ $d->status_denda }}</small>
                        @else - @endif
                    </td>
                    <td style="padding:9px 12px;border:1px solid #b8c8f0;"><span class="badge-pinjam-kembali">Dikembalikan</span></td>
                </tr>
                @empty
                <tr><td colspan="6" style="padding:16px;text-align:center;color:#aaa;border:1px solid #b8c8f0;">Belum ada pengembalian.</td></tr>
                @endforelse
            </tbody>
        </table>

        <a href="{{ route('anggota.dashboard') }}" class="btn-login">&laquo; Kembali ke Dashboard</a>
    </div>
</body>
</html>
