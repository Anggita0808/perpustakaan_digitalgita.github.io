<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profile - Library</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dark.css') }}">
</head>
<body>
<div class="admin-layout">
    @include('partials.sidebar-petugas')
    <div class="admin-main">
        <div class="topbar">
            <span class="topbar-title">Profile Petugas</span>
            <div class="topbar-right">
                <span>{{ Auth::user()->name }} | Petugas</span>
            </div>
        </div>
        <div class="admin-content">
            @if(session('success'))<div class="alert-success-dark">{{ session('success') }}</div>@endif
            <div class="table-dark-card" style="padding:20px;">
                <h3 style="font-size:15px;font-weight:700;color:#1a2a5e;margin-bottom:16px;border-bottom:2px solid #b8c8f0;padding-bottom:8px;">
                    Data Profile : {{ $user->username ?? $user->name }}
                </h3>
                <table style="width:100%;border-collapse:collapse;font-size:13px;">
                    <tbody>
                        <tr>
                            <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;width:200px;">Username</td>
                            <td style="padding:8px 12px;border:1px solid #b8c8f0;">{{ $user->username??'-' }}</td>
                            <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;width:200px;">NIK</td>
                            <td style="padding:8px 12px;border:1px solid #b8c8f0;">{{ $user->nomer_induk??'-' }}</td>
                        </tr>
                        <tr>
                            <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;">Email</td>
                            <td style="padding:8px 12px;border:1px solid #b8c8f0;">{{ $user->email }}</td>
                            <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;">Nama Lengkap</td>
                            <td style="padding:8px 12px;border:1px solid #b8c8f0;">{{ $user->name }}</td>
                        </tr>
                        <tr>
                            <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;">No Telp</td>
                            <td style="padding:8px 12px;border:1px solid #b8c8f0;">{{ $user->no_telp??'-' }}</td>
                            <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;">Jenis Kelamin</td>
                            <td style="padding:8px 12px;border:1px solid #b8c8f0;">{{ $user->jenis_kelamin??'-' }}</td>
                        </tr>
                        <tr>
                            <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;">Tanggal Lahir</td>
                            <td style="padding:8px 12px;border:1px solid #b8c8f0;">{{ $user->tanggal_lahir?\Carbon\Carbon::parse($user->tanggal_lahir)->format('d/m/Y'):'-' }}</td>
                            <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;">Bergabung</td>
                            <td style="padding:8px 12px;border:1px solid #b8c8f0;">{{ $user->created_at->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;">Alamat</td>
                            <td colspan="3" style="padding:8px 12px;border:1px solid #b8c8f0;">{{ $user->alamat??'-' }}</td>
                        </tr>
                    </tbody>
                </table>
                <div style="margin-top:14px;display:flex;justify-content:flex-end;">
                    <a href="{{ route('petugas.profile.edit') }}" class="btn-dark-primary">Edit Profile</a>
                </div>
            </div>
        </div>
</div>
</div>
</body>
</html>
