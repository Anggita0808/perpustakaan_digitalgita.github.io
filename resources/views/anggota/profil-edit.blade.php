<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Profil - Library</title>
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
        @if (session('wajib_isi'))
            <div class="alert-error" style="margin-bottom:14px;">{{ session('wajib_isi') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert-error" style="margin-bottom:14px;">{{ $errors->first() }}</div>
        @endif

        <div style="background:#fff;border:1px solid #b8c8f0;padding:20px;">
            <h3 style="font-size:14px;font-weight:700;color:#1a2a5e;margin-bottom:16px;border-bottom:2px solid #b8c8f0;padding-bottom:8px;">
                Form Edit Profil
            </h3>
            <form method="POST" action="{{ route('anggota.profil.update') }}" enctype="multipart/form-data">
                @csrf
                <table style="width:100%;border-collapse:collapse;font-size:13px;">
                    <tbody>
                        <tr>
                            <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;width:180px;">Foto Profile</td>
                            <td colspan="3" style="padding:8px 12px;border:1px solid #b8c8f0;">
                                @if($user->foto)
                                    <img src="{{ asset('storage/'.$user->foto) }}" style="width:60px;height:60px;object-fit:cover;border:1px solid #b8c8f0;margin-bottom:6px;display:block;">
                                @endif
                                <input type="file" name="foto" accept="image/*">
                                <button type="submit" name="hapus_foto" value="1" style="margin-left:10px;padding:4px 12px;background:#c0392b;color:#fff;border:none;font-family:Poppins,sans-serif;font-size:12px;cursor:pointer;" onclick="return confirm('Hapus foto?')">Hapus Foto</button>
                            </td>
                        </tr>
                        <tr>
                            <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;">Username *</td>
                            <td style="padding:8px 12px;border:1px solid #b8c8f0;"><input type="text" name="username" value="{{ old('username', $user->username) }}" style="width:100%;padding:6px 8px;border:1px solid #b8c8f0;font-family:Poppins,sans-serif;font-size:13px;" required></td>
                            <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;width:180px;">Nama Lengkap *</td>
                            <td style="padding:8px 12px;border:1px solid #b8c8f0;"><input type="text" name="name" value="{{ old('name', $user->name) }}" style="width:100%;padding:6px 8px;border:1px solid #b8c8f0;font-family:Poppins,sans-serif;font-size:13px;" required></td>
                        </tr>
                        <tr>
                            <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;">Email *</td>
                            <td style="padding:8px 12px;border:1px solid #b8c8f0;"><input type="email" name="email" value="{{ old('email', $user->email) }}" style="width:100%;padding:6px 8px;border:1px solid #b8c8f0;font-family:Poppins,sans-serif;font-size:13px;" required></td>
                            <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;">Nomor Induk *</td>
                            <td style="padding:8px 12px;border:1px solid #b8c8f0;"><input type="text" name="nomer_induk" value="{{ old('nomer_induk', $user->nomer_induk) }}" style="width:100%;padding:6px 8px;border:1px solid #b8c8f0;font-family:Poppins,sans-serif;font-size:13px;" required></td>
                        </tr>
                        <tr>
                            <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;">No. Telp *</td>
                            <td style="padding:8px 12px;border:1px solid #b8c8f0;"><input type="text" name="no_telp" value="{{ old('no_telp', $user->no_telp) }}" style="width:100%;padding:6px 8px;border:1px solid #b8c8f0;font-family:Poppins,sans-serif;font-size:13px;" required></td>
                            <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;">Jenis Kelamin *</td>
                            <td style="padding:8px 12px;border:1px solid #b8c8f0;"><input type="text" name="jenis_kelamin" value="{{ old('jenis_kelamin', $user->jenis_kelamin) }}" style="width:100%;padding:6px 8px;border:1px solid #b8c8f0;font-family:Poppins,sans-serif;font-size:13px;" required></td>
                        </tr>
                        <tr>
                            <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;">Tanggal Lahir *</td>
                            <td style="padding:8px 12px;border:1px solid #b8c8f0;"><input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $user->tanggal_lahir) }}" style="width:100%;padding:6px 8px;border:1px solid #b8c8f0;font-family:Poppins,sans-serif;font-size:13px;" required></td>
                            <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;">Kelas & Jurusan *</td>
                            <td style="padding:8px 12px;border:1px solid #b8c8f0;"><input type="text" name="kelas_jurusan" value="{{ old('kelas_jurusan', $user->kelas_jurusan) }}" style="width:100%;padding:6px 8px;border:1px solid #b8c8f0;font-family:Poppins,sans-serif;font-size:13px;" required></td>
                        </tr>
                        <tr>
                            <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;">Alamat *</td>
                            <td colspan="3" style="padding:8px 12px;border:1px solid #b8c8f0;"><textarea name="alamat" rows="3" style="width:100%;padding:6px 8px;border:1px solid #b8c8f0;font-family:Poppins,sans-serif;font-size:13px;" required>{{ old('alamat', $user->alamat) }}</textarea></td>
                        </tr>
                    </tbody>
                </table>
                <div style="margin-top:14px;display:flex;justify-content:space-between;">
                    @if ($user->profil_lengkap)
                        <a href="{{ route('anggota.profil') }}" class="btn-login">&laquo; Kembali</a>
                    @else
                        <span></span>
                    @endif
                    <button type="submit" class="btn-register">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
