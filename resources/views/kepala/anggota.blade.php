<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Anggota - Library</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dark.css') }}">
</head>
<body>
<div class="admin-layout">
    @include('partials.sidebar-kepala')
    <div class="admin-main">
        <div class="topbar">
            <span class="topbar-title">Daftar Anggota</span>
            <div class="topbar-right">
                <span>{{ Auth::user()->name }} | Kepala Perpustakaan</span>
            </div>
        </div>
        <div class="admin-content">
            @if (session('success'))<div class="alert-success-dark">{{ session('success') }}</div>@endif

            <form method="GET" action="{{ route('kepala.anggota') }}" class="search-dark">
                <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari username, nama lengkap, nik/nis...">
                <button type="submit" class="btn-dark-primary">Cari</button>
            </form>

            <div class="table-dark-card">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>No Telp</th>
                            <th>NIK/NIS</th>
                            <th>Nama Lengkap</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($anggotas as $i => $a)
                        <tr>
                            <td>{{ $i+1 }}</td>
                            <td>{{ $a->username ?? '-' }}</td>
                            <td>{{ $a->email }}</td>
                            <td>{{ $a->no_telp ?? '-' }}</td>
                            <td>{{ $a->nomer_induk ?? '-' }}</td>
                            <td>{{ $a->name }}</td>
                            <td>
                                <div class="aksi-dark">
                                    <a href="{{ route('kepala.anggota.show', $a->id) }}" class="btn-dark-info">Detail</a>
                                    <form method="POST" action="{{ route('kepala.anggota.destroy', $a->id) }}" onsubmit="return confirm('Hapus anggota ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-dark-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="td-empty-dark">Belum ada anggota terdaftar.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
</div>
</div>
</body>
</html>
