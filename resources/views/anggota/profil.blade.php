<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil - Library</title>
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

    <div style="max-width:860px;margin:24px auto;padding:0 20px;">
        @if (session('success'))
            <div class="alert-success" style="margin-bottom:14px;">{{ session('success') }}</div>
        @endif

        <div style="background:#fff;border:1px solid #b8c8f0;padding:20px;">
            <h3 style="font-size:15px;font-weight:700;color:#1a2a5e;margin-bottom:16px;border-bottom:2px solid #b8c8f0;padding-bottom:8px;">
                Data Profil : {{ $user->username ?? $user->name }}
            </h3>

            @if($user->foto)
            <div style="margin-bottom:14px;">
                <img src="{{ asset('storage/'.$user->foto) }}" alt="foto" style="width:80px;height:80px;object-fit:cover;border:1px solid #b8c8f0;">
            </div>
            @endif

            <table style="width:100%;border-collapse:collapse;font-size:13px;">
                <tbody>
                    <tr>
                        <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;width:200px;">Username</td>
                        <td style="padding:8px 12px;border:1px solid #b8c8f0;">{{ $user->username ?? '-' }}</td>
                        <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;width:200px;">Nama Lengkap</td>
                        <td style="padding:8px 12px;border:1px solid #b8c8f0;">{{ $user->name }}</td>
                    </tr>
                    <tr>
                        <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;">Email</td>
                        <td style="padding:8px 12px;border:1px solid #b8c8f0;">{{ $user->email }}</td>
                        <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;">Nomor Induk</td>
                        <td style="padding:8px 12px;border:1px solid #b8c8f0;">{{ $user->nomer_induk ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;">No. Telp</td>
                        <td style="padding:8px 12px;border:1px solid #b8c8f0;">{{ $user->no_telp ?? '-' }}</td>
                        <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;">Jenis Kelamin</td>
                        <td style="padding:8px 12px;border:1px solid #b8c8f0;">{{ $user->jenis_kelamin ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;">Tanggal Lahir</td>
                        <td style="padding:8px 12px;border:1px solid #b8c8f0;">{{ $user->tanggal_lahir ? \Carbon\Carbon::parse($user->tanggal_lahir)->format('d/m/Y') : '-' }}</td>
                        <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;">Kelas & Jurusan</td>
                        <td style="padding:8px 12px;border:1px solid #b8c8f0;">{{ $user->kelas_jurusan ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;">Alamat</td>
                        <td colspan="3" style="padding:8px 12px;border:1px solid #b8c8f0;">{{ $user->alamat ?? '-' }}</td>
                    </tr>
                </tbody>
            </table>

            <div style="margin-top:14px;display:flex;justify-content:space-between;align-items:center;">
                <a href="{{ route('anggota.dashboard') }}" class="btn-login">&laquo; Kembali</a>
                <a href="{{ route('anggota.profil.edit') }}" class="btn-register">Edit Profil</a>
            </div>
        </div>
    </div>
</body>
</html>
