<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Buku - Library</title>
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

    <div style="max-width:760px;margin:24px auto;padding:0 20px;">
        <div style="background:#eef3fc;border:1px solid #b8c8f0;padding:8px 14px;font-size:13px;color:#333;margin-bottom:12px;">
            Detail Buku &raquo; {{ $buku->kode_buku }}
        </div>

        <div style="background:#fff;border:1px solid #b8c8f0;padding:20px;">
            <h3 style="font-size:15px;font-weight:700;color:#1a2a5e;margin-bottom:16px;border-bottom:2px solid #b8c8f0;padding-bottom:8px;">
                Informasi Buku
            </h3>

            @if($buku->cover)
            <div style="margin-bottom:14px;">
                <img src="{{ asset('storage/'.$buku->cover) }}" alt="{{ $buku->judul }}" style="width:100px;height:130px;object-fit:cover;border:1px solid #b8c8f0;">
            </div>
            @endif

            <table style="width:100%;border-collapse:collapse;font-size:13px;margin-bottom:16px;">
                <tbody>
                    <tr>
                        <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;width:180px;">Kode Buku</td>
                        <td style="padding:8px 12px;border:1px solid #b8c8f0;">{{ $buku->kode_buku }}</td>
                        <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;width:180px;">Judul Buku</td>
                        <td style="padding:8px 12px;border:1px solid #b8c8f0;">{{ $buku->judul }}</td>
                    </tr>
                    <tr>
                        <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;">Penulis</td>
                        <td style="padding:8px 12px;border:1px solid #b8c8f0;">{{ $buku->penulis }}</td>
                        <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;">Tahun Terbit</td>
                        <td style="padding:8px 12px;border:1px solid #b8c8f0;">{{ $buku->tahun_terbit }}</td>
                    </tr>
                    <tr>
                        <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;">Stok Tersedia</td>
                        <td colspan="3" style="padding:8px 12px;border:1px solid #b8c8f0;">{{ $buku->stok }} buku</td>
                    </tr>
                </tbody>
            </table>

            <div style="display:flex;justify-content:space-between;align-items:center;">
                <a href="{{ route('anggota.daftar.buku') }}" class="btn-login">&laquo; Kembali ke Daftar Buku</a>
                @if ($sudahAjukan)
                    <span style="font-size:13px;color:#888;font-style:italic;">Pengajuan sudah dikirim, menunggu konfirmasi petugas.</span>
                @else
                    <button type="button" class="btn-register" onclick="document.getElementById('modalAjukan').classList.add('active')">
                        Ajukan Peminjaman
                    </button>
                @endif
            </div>
        </div>
    </div>

    <div class="modal-overlay" id="modalAjukan">
        <div style="background:#fff;border:1px solid #b8c8f0;padding:28px;width:360px;">
            <h4 style="font-size:14px;font-weight:700;color:#1a2a5e;margin-bottom:12px;">Konfirmasi Pengajuan Peminjaman</h4>
            <p style="font-size:13px;color:#333;margin-bottom:20px;line-height:1.7;">
                Pengajuan peminjaman buku <strong>{{ $buku->judul }}</strong> akan dikirim ke petugas. Silahkan tunggu konfirmasi.
            </p>
            <form method="POST" action="{{ route('anggota.buku.ajukan', $buku->id) }}">
                @csrf
                <div style="display:flex;gap:10px;justify-content:flex-end;">
                    <button type="button" class="btn-login" onclick="document.getElementById('modalAjukan').classList.remove('active')">Batal</button>
                    <button type="submit" class="btn-register">Ya, Ajukan</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
