<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengajuan - iPerpus</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dark.css') }}">
</head>
<body>
<div class="admin-layout">
    @include('partials.sidebar-petugas')
    <div class="admin-main">
        <div class="topbar">
            <span class="topbar-title">Pengajuan Peminjaman</span>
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
                <h3>Daftar Pengajuan - Pending</h3>
                <div class="table-dark-card">
                    <table>
                        <thead><tr><th>Cover</th><th>Judul Buku</th><th>Tgl Pinjam</th><th>Nama</th><th>NIK</th><th>Aksi</th></tr></thead>
                        <tbody>
                            @forelse ($pending as $p)
                            <tr>
                                <td><div class="cover-thumb-dark">@if($p->buku&&$p->buku->cover)<img src="{{ asset('storage/'.$p->buku->cover) }}" alt="">@endif</div></td>
                                <td><strong>{{ $p->buku->judul??'-' }}</strong></td>
                                <td>{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d/m/Y') }}</td>
                                <td><strong>{{ $p->user->name??'-' }}</strong></td>
                                <td>{{ $p->user->nomer_induk??'-' }}</td>
                                <td>
                                    <div class="aksi-dark">
                                        <form method="POST" action="{{ route('petugas.tolak', $p->id) }}" onsubmit="return confirm('Tolak pengajuan ini?')">
                                            @csrf <button type="submit" class="btn-dark-danger">Tolak</button>
                                        </form>
                                        <button class="btn-dark-success" onclick="openModal({{ $p->id }})">Pinjamkan</button>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="td-empty-dark">Tidak ada pengajuan pending.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="pj-dark-card">
                <h3>Dikonfirmasi oleh {{ Auth::user()->name }}</h3>
                <div class="table-dark-card">
                    <table>
                        <thead><tr><th>Cover</th><th>Judul Buku</th><th>Tgl Pinjam</th><th>Nama</th><th>NIK</th><th>Jatuh Tempo</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse ($dikonfirmasi as $d)
                            <tr>
                                <td><div class="cover-thumb-dark">@if($d->buku&&$d->buku->cover)<img src="{{ asset('storage/'.$d->buku->cover) }}" alt="">@endif</div></td>
                                <td><strong>{{ $d->buku->judul??'-' }}</strong></td>
                                <td>{{ \Carbon\Carbon::parse($d->tanggal_pinjam)->format('d/m/Y') }}</td>
                                <td><strong>{{ $d->user->name??'-' }}</strong></td>
                                <td>{{ $d->user->nomer_induk??'-' }}</td>
                                <td>{{ $d->tanggal_jatuh_tempo?\Carbon\Carbon::parse($d->tanggal_jatuh_tempo)->format('d/m/Y'):'-' }}</td>
                                <td><span class="badge-dark {{ $d->status==='Dipinjam'?'badge-dipinjam':'badge-ditolak' }}">{{ $d->status }}</span></td>
                            </tr>
                            @empty
                            <tr><td colspan="7" class="td-empty-dark">Belum ada konfirmasi.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="admin-footer"><span>&copy; {{ date('Y') }} iPerpus</span></div>
    </div>
</div>

<div class="modal-overlay" id="modalPinjam">
    <div class="modal-pinjam-dark">
        <h4>Konfirmasi Peminjaman Buku Ini?</h4>
        <form method="POST" id="formPinjam" action="">
            @csrf
            <label style="font-size:12px;color:#aaa;display:block;margin-bottom:6px;">Tanggal Jatuh Tempo (otomatis 5 hari)</label>
            <input type="date" name="tanggal_jatuh_tempo" id="inputJatuhTempo" class="modal-input-dark">
            <div class="modal-btns-center">
                <button type="button" class="btn-dark-secondary" onclick="closeModal()">Nanti saja</button>
                <button type="submit" class="btn-dark-primary">Ya, Pinjamkan</button>
            </div>
        </form>
    </div>
</div>
<script>
function openModal(id){const d=new Date();d.setDate(d.getDate()+5);const y=d.getFullYear();const m=String(d.getMonth()+1).padStart(2,'0');const day=String(d.getDate()).padStart(2,'0');document.getElementById('inputJatuhTempo').value=y+'-'+m+'-'+day;document.getElementById('formPinjam').action='/petugas/pengajuan/'+id+'/pinjamkan';document.getElementById('modalPinjam').classList.add('active');}
function closeModal(){document.getElementById('modalPinjam').classList.remove('active');}
</script>
</body>
</html>
