<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengembalian - iPerpus</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dark.css') }}">
</head>
<body>
<div class="admin-layout">
    @include('partials.sidebar-petugas')
    <div class="admin-main">
        <div class="topbar">
            <span class="topbar-title">Pengembalian Buku</span>
            <div class="topbar-right">
                <div class="topbar-user">
                    <div class="user-avatar-placeholder">{{ strtoupper(substr(Auth::user()->name,0,1)) }}</div>
                    <span>{{ Auth::user()->name }}</span>
                </div>
            </div>
        </div>
        <div class="admin-content">
            @if(session('success'))<div class="alert-success-dark">{{ session('success') }}</div>@endif

            <div class="pj-dark-card" style="margin-bottom:24px;">
                <h3>Daftar Pengembalian</h3>
                <div class="table-dark-card">
                    <table>
                        <thead><tr><th>Cover</th><th>Judul Buku</th><th>Tgl Pinjam</th><th>Nama</th><th>NIK</th><th>Jatuh Tempo</th><th>Status</th><th>Keterlambatan</th><th>Aksi</th></tr></thead>
                        <tbody>
                            @forelse ($dipinjam as $d)
                            @php
                                $jt = \Carbon\Carbon::parse($d->tanggal_jatuh_tempo);
                                $today = \Carbon\Carbon::today();
                                $terlambat = $today->gt($jt);
                                $hari = $terlambat ? $today->diffInDays($jt) : 0;
                                $menunggu = $d->status === 'Menunggu Konfirmasi';
                            @endphp
                            <tr>
                                <td><div class="cover-thumb-dark">@if($d->buku&&$d->buku->cover)<img src="{{ asset('storage/'.$d->buku->cover) }}" alt="">@endif</div></td>
                                <td><strong>{{ $d->buku->judul??'-' }}</strong></td>
                                <td>{{ \Carbon\Carbon::parse($d->tanggal_pinjam)->format('d/m/Y') }}</td>
                                <td><strong>{{ $d->user->name??'-' }}</strong></td>
                                <td>{{ $d->user->nomer_induk??'-' }}</td>
                                <td>{{ $jt->format('d/m/Y') }}</td>
                                <td>
                                    @if($menunggu)
                                        <span class="badge-dark" style="background:#f39c12;">Minta Kembali</span>
                                    @else
                                        <span class="badge-dark badge-dipinjam">Dipinjam</span>
                                    @endif
                                </td>
                                <td>
                                    @if($terlambat)
                                        <span style="color:#e74c3c;font-weight:700;">{{ $hari }} hari<br><small>Rp {{ number_format($hari*5000,0,',','.') }}</small></span>
                                    @else
                                        <span style="color:#2ecc71;">Tepat waktu</span>
                                    @endif
                                </td>
                                <td>
                                    @if($terlambat)
                                        <button class="btn-dark-danger" onclick="openDenda({{ $d->id }},{{ $hari }})">Hitung Denda</button>
                                    @else
                                        <form method="POST" action="{{ route('petugas.konfirmasi.kembali', $d->id) }}">
                                            @csrf <button type="submit" class="btn-dark-success">Konfirmasi</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="9" class="td-empty-dark">Tidak ada buku yang perlu dikonfirmasi.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="pj-dark-card">
                <h3>Dikonfirmasi oleh {{ Auth::user()->name }}</h3>
                <div class="table-dark-card">
                    <table>
                        <thead><tr><th>Cover</th><th>Judul Buku</th><th>Tgl Pinjam</th><th>NIK</th><th>Jatuh Tempo</th><th>Tgl Kembali</th><th>Total Denda</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse ($dikembalikan as $k)
                            <tr>
                                <td><div class="cover-thumb-dark">@if($k->buku&&$k->buku->cover)<img src="{{ asset('storage/'.$k->buku->cover) }}" alt="">@endif</div></td>
                                <td><strong>{{ $k->buku->judul??'-' }}</strong></td>
                                <td>{{ \Carbon\Carbon::parse($k->tanggal_pinjam)->format('d/m/Y') }}</td>
                                <td>{{ $k->user->nomer_induk??'-' }}</td>
                                <td>{{ \Carbon\Carbon::parse($k->tanggal_jatuh_tempo)->format('d/m/Y') }}</td>
                                <td>{{ $k->tgl_kembali?\Carbon\Carbon::parse($k->tgl_kembali)->format('d/m/Y'):'-' }}</td>
                                <td>@if($k->total_denda>0)<span style="color:#e74c3c;font-weight:600;">Rp {{ number_format($k->total_denda,0,',','.') }}</span>@else -@endif</td>
                                <td><span class="badge-dark badge-dikembalikan">Dikembalikan</span></td>
                            </tr>
                            @empty
                            <tr><td colspan="8" class="td-empty-dark">Belum ada pengembalian.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="admin-footer"><span>&copy; {{ date('Y') }} iPerpus</span></div>
    </div>
</div>

<div class="modal-overlay" id="modalDenda">
    <div class="modal-pinjam-dark">
        <h4>Hitung Denda Keterlambatan</h4>
        <p class="denda-info-dark">Denda: <strong>Rp 5.000 / hari</strong></p>
        <form method="POST" id="formDenda" action="">
            @csrf
            <label style="font-size:12px;color:#aaa;display:block;margin-bottom:6px;">Hari Keterlambatan*</label>
            <input type="number" name="hari_terlambat" id="inputHari" class="modal-input-dark" placeholder="Jumlah hari" min="1" required oninput="hitungPreview(this.value)">
            <div class="denda-preview-dark" id="dendaPreview" style="display:none;">Total Denda: <strong id="totalDendaText"></strong></div>
            <p class="denda-notif-dark">Notifikasi denda otomatis terkirim ke anggota.</p>
            <div class="modal-btns-center">
                <button type="button" class="btn-dark-secondary" onclick="closeDenda()">Batal</button>
                <button type="submit" class="btn-dark-primary">Konfirmasi Denda</button>
            </div>
        </form>
    </div>
</div>
<script>
function openDenda(id,h){document.getElementById('inputHari').value=h||'';document.getElementById('formDenda').action='/petugas/pengembalian/'+id+'/hitung-denda';if(h)hitungPreview(h);document.getElementById('modalDenda').classList.add('active');}
function closeDenda(){document.getElementById('modalDenda').classList.remove('active');document.getElementById('dendaPreview').style.display='none';}
function hitungPreview(h){if(h>0){document.getElementById('totalDendaText').textContent='Rp '+( h*5000).toLocaleString('id-ID');document.getElementById('dendaPreview').style.display='block';}else{document.getElementById('dendaPreview').style.display='none';}}
</script>
</body>
</html>
