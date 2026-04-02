<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pinjaman Saya - iPerpus</title>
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

    <div class="pinjaman-wrap">
        @if(session('success'))<div style="background:#fff3e0;border:1px solid #e67e22;border-radius:8px;padding:12px 16px;margin-bottom:16px;color:#e67e22;font-size:13px;font-weight:600;">{{ session('success') }}</div>@endif

        {{-- AKTIF --}}
        <div class="pinjaman-section">
            <h3 class="pinjaman-title">Aktif</h3>
            <div class="pinjaman-card">
                <table class="pinjaman-table">
                    <thead>
                        <tr>
                            <th>Cover</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($aktif as $p)
                            <tr>
                                <td>
                                    <div class="cover-sm">
                                        @if ($p->buku && $p->buku->cover)
                                            <img src="{{ asset('storage/'.$p->buku->cover) }}" alt="">
                                        @endif
                                    </div>
                                </td>
                                <td><strong>{{ $p->buku->judul ?? '-' }}</strong></td>
                                <td>{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d/m/Y') }}</td>
                                <td>{{ $p->tanggal_jatuh_tempo ? \Carbon\Carbon::parse($p->tanggal_jatuh_tempo)->format('d/m/Y') : '-' }}</td>
                                <td>
                                    @if ($p->status === 'Dipinjam')
                                        <span class="badge-pinjam-aktif">Dipinjam</span>
                                    @elseif ($p->status === 'Menunggu Konfirmasi')
                                        <span class="badge-pinjam-pending">Menunggu Konfirmasi</span>
                                    @else
                                        <span class="badge-pinjam-pending">Pending</span>
                                    @endif
                                </td>
                                <td>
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
                            <tr><td colspan="6" class="td-empty">Tidak ada pinjaman aktif.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- DIKEMBALIKAN --}}
        <div class="pinjaman-section" style="margin-top:32px;">
            <h3 class="pinjaman-title">Dikembalikan</h3>
            <div class="pinjaman-card">
                <table class="pinjaman-table">
                    <thead>
                        <tr>
                            <th>Cover</th>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Denda</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($dikembalikan as $d)
                            <tr>
                                <td>
                                    <div class="cover-sm">
                                        @if ($d->buku && $d->buku->cover)
                                            <img src="{{ asset('storage/'.$d->buku->cover) }}" alt="">
                                        @endif
                                    </div>
                                </td>
                                <td><strong>{{ $d->buku->judul ?? '-' }}</strong></td>
                                <td>{{ \Carbon\Carbon::parse($d->tanggal_pinjam)->format('d/m/Y') }}</td>
                                <td>{{ $d->tanggal_jatuh_tempo ? \Carbon\Carbon::parse($d->tanggal_jatuh_tempo)->format('d/m/Y') : '-' }}</td>
                                <td>
                                    @if($d->total_denda > 0)
                                        <span style="color:#e74c3c;font-weight:700;">Rp {{ number_format($d->total_denda,0,',','.') }}</span>
                                        @if($d->status_denda === 'Belum Lunas')
                                            <br><small style="color:#e74c3c;">Belum Lunas</small>
                                        @else
                                            <br><small style="color:#27ae60;">Lunas</small>
                                        @endif
                                    @else
                                        <span style="color:#27ae60;">-</span>
                                    @endif
                                </td>
                                <td><span class="badge-pinjam-kembali">Dikembalikan</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="td-empty">Belum ada pengembalian.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div style="margin-top:20px;">
            <a href="{{ route('anggota.dashboard') }}" class="db-back">← Kembali ke Dashboard</a>
        </div>
    </div>
</body>
</html>
