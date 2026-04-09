<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Buku - Library</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dark.css') }}">
</head>
<body>
<div class="admin-layout">
    @include('partials.sidebar-petugas')
    <div class="admin-main">
        <div class="topbar">
            <span class="topbar-title">Kelola Buku</span>
            <div class="topbar-right">
                <span>{{ Auth::user()->name }} | Petugas</span>
            </div>
        </div>
        <div class="admin-content">
            @if(session('success'))<div class="alert-success-dark">{{ session('success') }}</div>@endif

            <div class="toolbar-dark">
                <a href="{{ route('petugas.buku.tambah') }}" class="btn-dark-primary">+ Tambah Buku</a>
                <form method="GET" action="{{ route('petugas.buku') }}" class="search-dark-right">
                    <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari kode buku, judul buku...">
                    <button type="submit" class="btn-dark-primary">Cari</button>
                </form>
            </div>

            <div class="table-dark-card">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Judul Buku</th>
                            <th>Kode Buku</th>
                            <th>Penulis</th>
                            <th>Tahun Terbit</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($bukus as $i => $b)
                        <tr>
                            <td>{{ $i+1 }}</td>
                            <td>{{ $b->judul }}</td>
                            <td>{{ $b->kode_buku }}</td>
                            <td>{{ $b->penulis }}</td>
                            <td>{{ $b->tahun_terbit }}</td>
                            <td>{{ $b->stok }}</td>
                            <td>
                                <div class="aksi-dark">
                                  <a href="{{ route('petugas.buku.edit', $b->id) }}" class="btn-dark-success">Edit</a>
                                    <form method="POST" action="{{ route('petugas.buku.destroy', $b->id) }}" onsubmit="return confirm('Hapus buku ini?')">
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
</div>
</div>
</body>
</html>
