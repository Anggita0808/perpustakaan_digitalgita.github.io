<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profile - iPerpus</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dark.css') }}">
</head>
<body>
<div class="admin-layout">
    @include('partials.sidebar-petugas')
    <div class="admin-main">
        <div class="topbar">
            <span class="topbar-title">Profile Petugas</span>
            <div class="topbar-right">
                <div class="topbar-user">
                    <div class="user-avatar-placeholder">{{ strtoupper(substr(Auth::user()->name,0,1)) }}</div>
                    <span>{{ Auth::user()->name }}</span>
                </div>
            </div>
        </div>
        <div class="admin-content">
            @if(session('success'))<div class="alert-success-dark">{{ session('success') }}</div>@endif
            <div class="profile-dark-card">
                <div class="profile-dark-header">
                    <h2>{{ $user->username ?? $user->name }}</h2>
                    <p>Petugas</p>
                </div>
                <div class="profile-dark-content">
                    <div class="profile-dark-foto">
                        @if($user->foto)<img src="{{ asset('storage/'.$user->foto) }}" alt="">
                        @else<i class="fas fa-user"></i>@endif
                    </div>
                    <div class="profile-dark-grid">
                        <div class="profile-dark-item"><label>Username :</label><span>{{ $user->username??'-' }}</span></div>
                        <div class="profile-dark-item"><label>NIK :</label><span>{{ $user->nomer_induk??'-' }}</span></div>
                        <div class="profile-dark-item"><label>Email :</label><span>{{ $user->email }}</span></div>
                        <div class="profile-dark-item"><label>Nama Lengkap :</label><span>{{ $user->name }}</span></div>
                        <div class="profile-dark-item"><label>No Telp :</label><span>{{ $user->no_telp??'-' }}</span></div>
                        <div class="profile-dark-item"><label>Jenis Kelamin :</label><span>{{ $user->jenis_kelamin??'-' }}</span></div>
                        <div class="profile-dark-item"><label>Role :</label><span>Petugas</span></div>
                        <div class="profile-dark-item"><label>Tanggal Lahir :</label><span>{{ $user->tanggal_lahir?\Carbon\Carbon::parse($user->tanggal_lahir)->format('d/m/Y'):'-' }}</span></div>
                        <div class="profile-dark-item"><label>Bergabung :</label><span>{{ $user->created_at->format('d/m/Y') }}</span></div>
                        <div class="profile-dark-item"><label>Alamat :</label><span>{{ $user->alamat??'-' }}</span></div>
                    </div>
                </div>
                <div style="margin-top:24px;display:flex;justify-content:flex-end;">
                    <a href="{{ route('petugas.profile.edit') }}" class="btn-dark-primary">Edit Akun</a>
                </div>
            </div>
        </div>
        <div class="admin-footer"><span>&copy; {{ date('Y') }} iPerpus</span></div>
    </div>
</div>
</body>
</html>
