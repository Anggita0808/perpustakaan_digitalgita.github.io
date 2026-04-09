<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Petugas - Library</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dark.css') }}">
</head>
<body>
<div class="admin-layout">
    @include('partials.sidebar-kepala')
    <div class="admin-main">
        <div class="topbar">
            <span class="topbar-title">Tambah Akun Petugas</span>
            <div class="topbar-right">
                <span>{{ Auth::user()->name }} | Kepala Perpustakaan</span>
            </div>
        </div>
        <div class="admin-content">
            @if ($errors->any())<div class="alert-error-dark">{{ $errors->first() }}</div>@endif

            <div class="table-dark-card" style="padding:20px;">
                <h3 style="font-size:14px;font-weight:700;color:#1a2a5e;margin-bottom:16px;border-bottom:2px solid #b8c8f0;padding-bottom:8px;">
                    Form Tambah Akun Petugas Baru
                </h3>
                <form method="POST" action="{{ route('kepala.petugas.store') }}" enctype="multipart/form-data">
                    @csrf
                    <table style="width:100%;border-collapse:collapse;font-size:13px;">
                        <tbody>
                            <tr>
                                <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;width:180px;">Username *</td>
                                <td style="padding:8px 12px;border:1px solid #b8c8f0;"><input type="text" name="username" value="{{ old('username') }}" style="width:100%;padding:6px 8px;border:1px solid #b8c8f0;font-family:Poppins,sans-serif;font-size:13px;" required></td>
                                <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;width:180px;">Nama Lengkap *</td>
                                <td style="padding:8px 12px;border:1px solid #b8c8f0;"><input type="text" name="name" value="{{ old('name') }}" style="width:100%;padding:6px 8px;border:1px solid #b8c8f0;font-family:Poppins,sans-serif;font-size:13px;" required></td>
                            </tr>
                            <tr>
                                <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;">Email *</td>
                                <td style="padding:8px 12px;border:1px solid #b8c8f0;"><input type="email" name="email" value="{{ old('email') }}" style="width:100%;padding:6px 8px;border:1px solid #b8c8f0;font-family:Poppins,sans-serif;font-size:13px;" required></td>
                                <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;">Nomer Induk *</td>
                                <td style="padding:8px 12px;border:1px solid #b8c8f0;"><input type="text" name="nomer_induk" value="{{ old('nomer_induk') }}" style="width:100%;padding:6px 8px;border:1px solid #b8c8f0;font-family:Poppins,sans-serif;font-size:13px;" required></td>
                            </tr>
                            <tr>
                                <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;">No. Telp *</td>
                                <td style="padding:8px 12px;border:1px solid #b8c8f0;"><input type="text" name="no_telp" value="{{ old('no_telp') }}" style="width:100%;padding:6px 8px;border:1px solid #b8c8f0;font-family:Poppins,sans-serif;font-size:13px;" required></td>
                                <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;">Jenis Kelamin *</td>
                                <td style="padding:8px 12px;border:1px solid #b8c8f0;">
                                    <select name="jenis_kelamin" style="width:100%;padding:6px 8px;border:1px solid #b8c8f0;font-family:Poppins,sans-serif;font-size:13px;" required>
                                        <option value="">-- Pilih --</option>
                                        <option value="Laki-laki" {{ old('jenis_kelamin')=='Laki-laki'?'selected':'' }}>Laki-laki</option>
                                        <option value="Perempuan" {{ old('jenis_kelamin')=='Perempuan'?'selected':'' }}>Perempuan</option>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;">Password *</td>
                                <td style="padding:8px 12px;border:1px solid #b8c8f0;"><input type="password" name="password" style="width:100%;padding:6px 8px;border:1px solid #b8c8f0;font-family:Poppins,sans-serif;font-size:13px;" required></td>
                                <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;">Tanggal Lahir *</td>
                                <td style="padding:8px 12px;border:1px solid #b8c8f0;"><input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" style="width:100%;padding:6px 8px;border:1px solid #b8c8f0;font-family:Poppins,sans-serif;font-size:13px;" required></td>
                            </tr>
                            <tr>
                                <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;">Foto</td>
                                <td colspan="3" style="padding:8px 12px;border:1px solid #b8c8f0;"><input type="file" name="foto" accept="image/*"></td>
                            </tr>
                            <tr>
                                <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;">Alamat *</td>
                                <td colspan="3" style="padding:8px 12px;border:1px solid #b8c8f0;"><textarea name="alamat" rows="3" style="width:100%;padding:6px 8px;border:1px solid #b8c8f0;font-family:Poppins,sans-serif;font-size:13px;" required>{{ old('alamat') }}</textarea></td>
                            </tr>
                        </tbody>
                    </table>
                    <div style="margin-top:14px;display:flex;justify-content:space-between;">
                        <a href="{{ route('kepala.petugas') }}" class="btn-dark-secondary">&laquo; Kembali</a>
                        <button type="submit" class="btn-dark-primary">Buat Akun</button>
                    </div>
                </form>
            </div>
        </div>
</div>
</div>
</body>
</html>
