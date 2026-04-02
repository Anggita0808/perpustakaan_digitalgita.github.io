<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Profil - iPerpus</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/anggota.css') }}">
</head>
<body>
    <nav class="navbar-admin">
        <div class="nav-brand"><i class="fas fa-book-open"></i> iPerpus</div>
        <div class="nav-right">
            <span>{{ Auth::user()->name }} | Anggota</span>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf <button type="submit" class="btn-logout">Logout</button>
            </form>
        </div>
    </nav>

    <div class="profil-anggota-wrap">
        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="profil-anggota-card">
            {{-- Foto + nama + tombol --}}
            <div class="profil-top">
                <div class="profil-foto-wrap">
                    @if ($user->foto)
                        <img src="{{ asset('storage/'.$user->foto) }}" alt="foto" class="profil-foto-img">
                    @else
                        <div class="profil-foto-placeholder"><i class="fas fa-user"></i></div>
                    @endif
                </div>
                <div>
                    <h3 class="profil-nama">{{ $user->username ?? $user->name }}</h3>
                    <div class="profil-foto-btns">
                        <a href="{{ route('anggota.profil.edit') }}" class="btn-upload-foto-baru">Upload Foto Baru</a>
                        <a href="{{ route('anggota.profil.edit') }}" class="btn-hapus-foto-anggota">Hapus Foto</a>
                    </div>
                </div>
            </div>

            {{-- Form fields (readonly) --}}
            <div class="profil-form-grid">
                <div class="profil-field">
                    <label>Username*</label>
                    <input type="text" value="{{ $user->username ?? '-' }}" readonly>
                </div>
                <div class="profil-field">
                    <label>Nama Lengkap</label>
                    <input type="text" value="{{ $user->name }}" readonly>
                </div>
                <div class="profil-field">
                    <label>Email*</label>
                    <input type="text" value="{{ $user->email }}" readonly>
                </div>
                <div class="profil-field">
                    <label>Nomor Induk*</label>
                    <input type="text" value="{{ $user->nomer_induk ?? '-' }}" readonly>
                </div>
                <div class="profil-field">
                    <label>No.tip*</label>
                    <input type="text" value="{{ $user->no_telp ?? '-' }}" readonly>
                </div>
                <div class="profil-field">
                    <label>Jenis Kelamin*</label>
                    <input type="text" value="{{ $user->jenis_kelamin ?? '-' }}" readonly>
                </div>
                <div class="profil-field">
                    <label>Tanggal lahir*</label>
                    <input type="text" value="{{ $user->tanggal_lahir ? \Carbon\Carbon::parse($user->tanggal_lahir)->format('d/m/Y') : '-' }}" readonly>
                </div>
                <div class="profil-field">
                    <label>Alamat Lengkap*</label>
                    <input type="text" value="{{ $user->alamat ?? '-' }}" readonly>
                </div>
                <div class="profil-field">
                    <label>Kelas & Jurusan*</label>
                    <input type="text" value="{{ $user->kelas_jurusan ?? '-' }}" readonly>
                </div>
            </div>

            <div class="profil-action-row">
                <a href="{{ route('anggota.profil.edit') }}" class="btn-simpan-profil">Edit Profil</a>
            </div>
        </div>

        <div style="margin-top:16px;">
            <a href="{{ route('anggota.dashboard') }}" class="db-back">← Kembali ke Dashboard</a>
        </div>
    </div>
</body>
</html>
