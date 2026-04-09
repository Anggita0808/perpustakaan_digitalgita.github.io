<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pengajuan - Library</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dark.css') }}">
</head>
<body>
<div class="admin-layout">
    @include('partials.sidebar-petugas')
    <div class="admin-main">
        <div class="topbar">
            <span class="topbar-title">Pengajuan Peminjaman</span>
            <div class="topbar-right">
                <span>{{ Auth::user()->name }} | Petugas</span>
            </div>
        </div>
        <div class="admin-content">
            @if(session('success'))<div class="alert-success-dark">{{ session('success') }}</div>@endif

            <div class="pj-dark-card" style="margin-bottom:20px;">
                <h3>Daftar Pengajuan - Menunggu Konfirmasi</h3>
                <div class="table-dark-card">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul Buku</th>
                                <th>Tgl Pinjam</th>
                                <th>Nama Anggota</th>
                                <th>NIK</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pending as $i => $p)
                            <tr>
                                <td>{{ $i+1 }}</td>
                                <td>{{ $p->buku->judul ?? '-' }}</td>
                                <td>{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d/m/Y') }}</td>
                                <td>{{ $p->user->name ?? '-' }}</td>
                                <td>{{ $p->user->nomer_induk ?? '-' }}</td>
                                <td>
                                    <div class="aksi-dark">
                                        <button class="btn-dark-danger" onclick="openModalTolak({{ $p->id }})">Tolak</button>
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
                <h3>Sudah Dikonfirmasi oleh {{ Auth::user()->name }}</h3>
                <div class="table-dark-card">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Judul Buku</th>
                                <th>Tgl Pinjam</th>
                                <th>Nama Anggota</th>
                                <th>NIK</th>
                                <th>Jatuh Tempo</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($dikonfirmasi as $i => $d)
                            <tr>
                                <td>{{ $i+1 }}</td>
                                <td>{{ $d->buku->judul ?? '-' }}</td>
                                <td>{{ \Carbon\Carbon::parse($d->tanggal_pinjam)->format('d/m/Y') }}</td>
                                <td>{{ $d->user->name ?? '-' }}</td>
                                <td>{{ $d->user->nomer_induk ?? '-' }}</td>
                                <td>{{ $d->tanggal_jatuh_tempo ? \Carbon\Carbon::parse($d->tanggal_jatuh_tempo)->format('d/m/Y') : '-' }}</td>
                                <td>
                                    <span class="badge-dark {{ $d->status==='Dipinjam'?'badge-dipinjam':'badge-ditolak' }}">{{ $d->status }}</span>
                                    @if($d->status == 'Ditolak' && $d->alasan)
                                        <div style="font-size:11px;color:#888;margin-top:3px;">{{ $d->alasan }}</div>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="7" class="td-empty-dark">Belum ada konfirmasi.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
</div>
</div>

<div class="modal-overlay" id="modalPinjam">
    <div class="modal-pinjam-dark">
        <h4>Konfirmasi Peminjaman Buku</h4>
        <form method="POST" id="formPinjam" action="">
            @csrf
            <label style="font-size:12px;color:#555;display:block;margin-bottom:5px;">Tanggal Jatuh Tempo (otomatis 5 hari)</label>
            <input type="date" name="tanggal_jatuh_tempo" id="inputJatuhTempo" class="modal-input-dark">
            <div class="modal-btns-center">
                <button type="button" class="btn-dark-secondary" onclick="closeModal()">Batal</button>
                <button type="submit" class="btn-dark-primary">Ya, Pinjamkan</button>
            </div>
        </form>
    </div>
</div>

<div class="modal-overlay" id="modalTolak">
    <div class="modal-pinjam-dark">
        <h4>Alasan Penolakan</h4>
        <form method="POST" id="formTolak" action="">
            @csrf
            <label style="font-size:12px;color:#555;display:block;margin-bottom:5px;">Masukkan alasan penolakan</label>
            <textarea name="alasan" class="modal-input-dark" rows="3" required placeholder="Contoh: Masih memiliki denda..."></textarea>
            <div class="modal-btns-center">
                <button type="button" class="btn-dark-secondary" onclick="closeModalTolak()">Batal</button>
                <button type="submit" class="btn-dark-danger">Kirim Penolakan</button>
            </div>
        </form>
    </div>
</div>

<script>
function openModal(id){
    const d=new Date();d.setDate(d.getDate()+5);
    const y=d.getFullYear(),m=String(d.getMonth()+1).padStart(2,'0'),day=String(d.getDate()).padStart(2,'0');
    document.getElementById('inputJatuhTempo').value=y+'-'+m+'-'+day;
    document.getElementById('formPinjam').action='/petugas/pengajuan/'+id+'/pinjamkan';
    document.getElementById('modalPinjam').classList.add('active');
}
function closeModal(){document.getElementById('modalPinjam').classList.remove('active');}
function openModalTolak(id){document.getElementById('formTolak').action='/petugas/pengajuan/'+id+'/tolak';document.getElementById('modalTolak').classList.add('active');}
function closeModalTolak(){document.getElementById('modalTolak').classList.remove('active');}
</script>
</body>
</html>
