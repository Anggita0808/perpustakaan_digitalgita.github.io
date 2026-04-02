<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Anggota - iPerpus</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dark.css') }}">
</head>
<body>
<div class="admin-layout">
    @include('partials.sidebar-kepala')
    <div class="admin-main">
        <div class="topbar">
            <span class="topbar-title">Daftar Anggota</span>
            <div class="topbar-right">
                <div class="topbar-user">
                    <div class="user-avatar-placeholder">{{ strtoupper(substr(Auth::user()->name,0,1)) }}</div>
                    <span>{{ Auth::user()->name }}</span>
                </div>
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
                    <thead><tr><th>Profile</th><th>Username</th><th>Email</th><th>No Telp</th><th>NIK/NIS</th><th>Nama Lengkap</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @forelse ($anggotas as $a)
                        <tr>
                            <td>
                                <div class="foto-thumb-dark">
                                    @if ($a->foto)<img src="{{ asset('storage/'.$a->foto) }}" alt="">
                                    @else<i class="fas fa-user"></i>@endif
                                </div>
                            </td>
                            <td>{{ $a->username ?? '-' }}</td>
                            <td>{{ $a->email }}</td>
                            <td>{{ $a->no_telp ?? '-' }}</td>
                            <td>{{ $a->nomer_induk ?? '-' }}</td>
                            <td>{{ $a->name }}</td>
                            <td>
                                <div class="aksi-dark">
                                    <a href="{{ route('kepala.anggota.show', $a->id) }}" class="btn-dark-info"><i class="fas fa-eye"></i></a>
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
        <div class="admin-footer"><span>&copy; {{ date('Y') }} iPerpus</span></div>
    </div>
</div>
</body>
</html>
