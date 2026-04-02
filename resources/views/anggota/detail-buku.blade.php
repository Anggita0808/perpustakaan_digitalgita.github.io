<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Detail Buku - iPerpus</title>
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

    <div class="detail-wrap">

        {{-- BREADCRUMB --}}
        <div class="detail-breadcrumb">
            Detail Buku - {{ $buku->kode_buku }}
        </div>

        {{-- CARD DETAIL --}}
        <div class="detail-card">
            <div class="detail-top">
                <div class="detail-cover">
                    @if ($buku->cover)
                        <img src="{{ asset('storage/'.$buku->cover) }}" alt="{{ $buku->judul }}">
                    @else
                        <div class="detail-cover-placeholder"><i class="fas fa-book"></i></div>
                    @endif
                </div>
                <div class="detail-title">
                    <h2>{{ $buku->judul }}</h2>
                    <p>{{ $buku->penulis }}</p>
                </div>
            </div>

            <hr class="detail-divider">

            <div class="detail-info-grid">
                <div class="detail-info-item">
                    <label>Kode Buku :</label>
                    <span>{{ $buku->kode_buku }}</span>
                </div>
                <div class="detail-info-item">
                    <label>Judul Buku :</label>
                    <span>{{ $buku->judul }}</span>
                </div>
                <div class="detail-info-item">
                    <label>Tahun Terbit :</label>
                    <span>{{ $buku->tahun_terbit }}</span>
                </div>
                <div class="detail-info-item">
                    <label>Penulis :</label>
                    <span>{{ $buku->penulis }}</span>
                </div>
                <div class="detail-info-item">
                    <label>Stok Buku :</label>
                    <span>{{ $buku->stok }} Buku Tersedia</span>
                </div>
            </div>

            {{-- TOMBOL AKSI --}}
            <div class="detail-action">
                @if ($sudahAjukan)
                    {{-- Screenshot 4: sudah ajukan, tampilkan tombol Kembali --}}
                    <a href="{{ route('anggota.daftar.buku') }}" class="btn-kembali-detail">
                        Kembali <i class="fas fa-clock"></i>
                    </a>
                @else
                    <form method="POST" action="{{ route('anggota.buku.ajukan', $buku->id) }}" id="formAjukan">
                        @csrf
                        <button type="button" class="btn-ajukan-pinjaman" onclick="showKonfirmasi()">
                            Ajukan Peminjaman <i class="fas fa-hand-pointer"></i>
                        </button>
                    </form>
                @endif
            </div>
        </div>

        <div style="margin-top:16px;">
            <a href="{{ route('anggota.daftar.buku') }}" class="db-back">← Kembali ke Daftar Buku</a>
        </div>
    </div>

    {{-- MODAL KONFIRMASI PENGAJUAN --}}
    <div class="modal-ajukan-overlay" id="modalAjukan">
        <div class="modal-ajukan">
            <div class="modal-ajukan-icon">
                <i class="fas fa-paper-plane"></i>
            </div>
            <p>Pengajuan peminjaman buku telah terkirim silahkan tunggu konfirmasi...</p>
            <form method="POST" action="{{ route('anggota.buku.ajukan', $buku->id) }}">
                @csrf
                <button type="submit" class="btn-mengerti">Mengerti</button>
            </form>
        </div>
    </div>

    <script>
        function showKonfirmasi() {
            document.getElementById('modalAjukan').classList.add('active');
        }

        // Jika session berhasil_ajukan, langsung tampilkan halaman sudah ajukan (reload)
        @if (session('berhasil_ajukan'))
            // sudah dihandle oleh blade $sudahAjukan
        @endif
    </script>
</body>
</html>
