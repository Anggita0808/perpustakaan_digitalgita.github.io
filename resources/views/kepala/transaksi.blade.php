<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Transaksi - iPerpus</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dark.css') }}">
</head>
<body>
<div class="admin-layout">
    @include('partials.sidebar-kepala')
    <div class="admin-main">
        <div class="topbar">
            <span class="topbar-title">Transaksi</span>
            <div class="topbar-right">
                <div class="topbar-user">
                    <div class="user-avatar-placeholder">{{ strtoupper(substr(Auth::user()->name,0,1)) }}</div>
                    <span>{{ Auth::user()->name }}</span>
                </div>
            </div>
        </div>
        <div class="admin-content">
            <div class="tabs-dark">
                <button class="tab-btn-dark {{ $tab==='peminjaman'?'active':'inactive' }}" onclick="switchTab('peminjaman')">Peminjaman</button>
                <button class="tab-btn-dark {{ $tab==='pengembalian'?'active':'inactive' }}" onclick="switchTab('pengembalian')">Pengembalian</button>
            </div>

            <div class="tab-content {{ $tab==='peminjaman'?'active':'' }}" id="tab-peminjaman">
                <div class="table-dark-card">
                    <table>
                        <thead><tr><th>Cover</th><th>NIK</th><th>Nama Anggota</th><th>Judul Buku</th><th>Tgl Pinjam</th><th>Jatuh Tempo</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse ($peminjaman as $t)
                            <tr>
                                <td><div class="cover-thumb-dark">@if($t->buku&&$t->buku->cover)<img src="{{ asset('storage/'.$t->buku->cover) }}" alt="">@endif</div></td>
                                <td>{{ $t->user->nomer_induk??'-' }}</td>
                                <td>{{ $t->user->name??'-' }}</td>
                                <td>{{ $t->buku->judul??'-' }}</td>
                                <td>{{ \Carbon\Carbon::parse($t->tanggal_pinjam)->format('d/m/Y') }}</td>
                                <td>{{ \Carbon\Carbon::parse($t->tanggal_jatuh_tempo)->format('d/m/Y') }}</td>
                                <td><span class="badge-dark {{ $t->status==='Dipinjam'?'badge-dipinjam':'badge-ditolak' }}">{{ $t->status }}</span></td>
                            </tr>
                            @empty
                            <tr><td colspan="7" class="td-empty-dark">Belum ada data peminjaman.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="tab-content {{ $tab==='pengembalian'?'active':'' }}" id="tab-pengembalian">
                <div class="table-dark-card">
                    <table>
                        <thead><tr><th>Cover</th><th>NIK</th><th>Judul Buku</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Total Denda</th><th>Status Denda</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse ($pengembalian as $t)
                            <tr>
                                <td><div class="cover-thumb-dark">@if($t->buku&&$t->buku->cover)<img src="{{ asset('storage/'.$t->buku->cover) }}" alt="">@endif</div></td>
                                <td>{{ $t->user->nomer_induk??'-' }}</td>
                                <td>{{ $t->buku->judul??'-' }}</td>
                                <td>{{ \Carbon\Carbon::parse($t->tanggal_pinjam)->format('d/m/Y') }}</td>
                                <td>{{ $t->tgl_kembali?\Carbon\Carbon::parse($t->tgl_kembali)->format('d/m/Y'):'-' }}</td>
                                <td>@if($t->total_denda>0)<span style="color:#e74c3c;font-weight:600;">Rp {{ number_format($t->total_denda,0,',','.') }}</span>@else -@endif</td>
                                <td>{{ $t->status_denda??'-' }}</td>
                                <td><span class="badge-dark badge-dikembalikan">Dikembalikan</span></td>
                            </tr>
                            @empty
                            <tr><td colspan="8" class="td-empty-dark">Belum ada data pengembalian.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="admin-footer"><span>&copy; {{ date('Y') }} iPerpus</span></div>
    </div>
</div>
<script>
function switchTab(tab){
    document.querySelectorAll('.tab-content').forEach(el=>el.classList.remove('active'));
    document.querySelectorAll('.tab-btn-dark').forEach(el=>{el.classList.remove('active');el.classList.add('inactive');});
    document.getElementById('tab-'+tab).classList.add('active');
    event.target.classList.add('active');event.target.classList.remove('inactive');
}
</script>
</body>
</html>
