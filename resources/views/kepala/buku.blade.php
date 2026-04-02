<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Buku - iPerpus</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dark.css') }}">
</head>
<body>
<div class="admin-layout">
    @include('partials.sidebar-kepala')
    <div class="admin-main">
        <div class="topbar">
            <span class="topbar-title">Daftar Buku</span>
            <div class="topbar-right">
                <div class="topbar-user">
                    <div class="user-avatar-placeholder">{{ strtoupper(substr(Auth::user()->name,0,1)) }}</div>
                    <span>{{ Auth::user()->name }}</span>
                </div>
            </div>
        </div>
        <div class="admin-content">
            @if (session('success'))<div class="alert-success-dark">{{ session('success') }}</div>@endif
            @if ($errors->any())<div class="alert-error-dark">{{ $errors->first() }}</div>@endif

            <div class="toolbar-dark">
                <button class="btn-dark-primary" onclick="document.getElementById('modalTambah').classList.add('active')">
                    <i class="fas fa-plus"></i> Tambah Buku
                </button>
                <form method="GET" action="{{ route('kepala.buku') }}" class="search-dark-right">
                    <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari kode buku, judul buku...">
                    <button type="submit" class="btn-dark-primary">Cari</button>
                </form>
            </div>

            <div class="table-dark-card">
                <table>
                    <thead><tr><th>Cover</th><th>Judul Buku</th><th>Kode Buku</th><th>Penulis</th><th>Tahun Terbit</th><th>Stok</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @forelse ($bukus as $b)
                        <tr>
                            <td><div class="cover-thumb-dark">@if($b->cover)<img src="{{ asset('storage/'.$b->cover) }}" alt="">@endif</div></td>
                            <td><strong>{{ $b->judul }}</strong></td>
                            <td>{{ $b->kode_buku }}</td>
                            <td>{{ $b->penulis }}</td>
                            <td>{{ $b->tahun_terbit }}</td>
                            <td>{{ $b->stok }}</td>
                            <td>
                                <div class="aksi-dark">
                                    <button class="btn-dark-success">Edit</button>
                                    <form method="POST" action="{{ route('kepala.buku.destroy', $b->id) }}" onsubmit="return confirm('Hapus buku ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-dark-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="td-empty-dark">Belum ada buku.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="admin-footer"><span>&copy; {{ date('Y') }} iPerpus</span></div>
    </div>
</div>

<div class="modal-overlay" id="modalTambah">
    <div class="modal-form-dark">
        <h4><i class="fas fa-book"></i> Tambah Buku Baru</h4>
        <form method="POST" action="{{ route('kepala.buku.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-group-dark"><label>Judul Buku*</label><input type="text" name="judul" placeholder="Judul buku" required></div>
            <div class="form-row-2-dark">
                <div class="form-group-dark"><label>Penulis*</label><input type="text" name="penulis" placeholder="Penulis" required></div>
                <div class="form-group-dark"><label>Tahun Terbit*</label><input type="text" name="tahun_terbit" placeholder="dd/mm/yyyy" required></div>
            </div>
            <div class="form-row-2-dark">
                <div class="form-group-dark"><label>Stok*</label><input type="number" name="stok" placeholder="Stok" min="0" required></div>
                <div class="form-group-dark"><label>Cover</label><input type="file" name="cover" accept="image/*" style="color:#aaa;"></div>
            </div>
            <div class="modal-btns-dark">
                <button type="button" class="btn-dark-secondary" onclick="document.getElementById('modalTambah').classList.remove('active')">Batal</button>
                <button type="submit" class="btn-dark-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
<script>@if($errors->any()) document.getElementById('modalTambah').classList.add('active'); @endif</script>
</body>
</html>
