<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Profil - iPerpus</title>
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

        @if (session('wajib_isi'))
            <div class="alert-wajib">⚠️ {{ session('wajib_isi') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <div class="profil-anggota-card">
            <form method="POST" action="{{ route('anggota.profil.update') }}" enctype="multipart/form-data">
                @csrf

                {{-- Foto --}}
                <div class="profil-top">
                    <div class="profil-foto-wrap" onclick="document.getElementById('fotoInput').click()" style="cursor:pointer;">
                        @if ($user->foto)
                            <img src="{{ asset('storage/'.$user->foto) }}" alt="foto" class="profil-foto-img" id="previewImg">
                        @else
                            <div class="profil-foto-placeholder" id="previewPlaceholder"><i class="fas fa-user"></i></div>
                            <img id="previewImg" src="" alt="" class="profil-foto-img" style="display:none;">
                        @endif
                    </div>
                    <div>
                        <h3 class="profil-nama">{{ $user->username ?? $user->name }}</h3>
                        <div class="profil-foto-btns">
                            <label for="fotoInput" class="btn-upload-foto-baru">Upload Foto Baru</label>
                            <button type="submit" name="hapus_foto" value="1" class="btn-hapus-foto-anggota" onclick="return confirm('Hapus foto?')">Hapus Foto</button>
                        </div>
                        <input type="file" name="foto" id="fotoInput" accept="image/*" style="display:none;" onchange="previewFoto(this)">
                    </div>
                </div>

                {{-- Fields --}}
                <div class="profil-form-grid">
                    <div class="profil-field">
                        <label>Username*</label>
                        <input type="text" name="username" value="{{ old('username', $user->username) }}" placeholder="Username" required>
                    </div>
                    <div class="profil-field">
                        <label>Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" placeholder="Nama lengkap" required>
                    </div>
                    <div class="profil-field">
                        <label>Email*</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" placeholder="Email" required>
                    </div>
                    <div class="profil-field">
                        <label>Nomor Induk*</label>
                        <input type="text" name="nomer_induk" value="{{ old('nomer_induk', $user->nomer_induk) }}" placeholder="Nomor induk" required>
                    </div>
                    <div class="profil-field">
                        <label>No.tip*</label>
                        <input type="text" name="no_telp" value="{{ old('no_telp', $user->no_telp) }}" placeholder="No. telepon" required>
                    </div>
                    <div class="profil-field">
                        <label>Jenis Kelamin*</label>
                        <input type="text" name="jenis_kelamin" value="{{ old('jenis_kelamin', $user->jenis_kelamin) }}" placeholder="Laki-laki / Perempuan" required>
                    </div>
                    <div class="profil-field">
                        <label>Tanggal lahir*</label>
                        <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $user->tanggal_lahir) }}" required>
                    </div>
                    <div class="profil-field">
                        <label>Alamat Lengkap*</label>
                        <textarea name="alamat" rows="3" placeholder="Alamat lengkap" required>{{ old('alamat', $user->alamat) }}</textarea>
                    </div>
                    <div class="profil-field">
                        <label>Kelas & Jurusan*</label>
                        <input type="text" name="kelas_jurusan" value="{{ old('kelas_jurusan', $user->kelas_jurusan) }}" placeholder="Contoh: XII PPLG 3" required>
                    </div>
                </div>

                <div class="profil-action-row">
                    @if ($user->profil_lengkap)
                        <a href="{{ route('anggota.profil') }}" class="btn-kembali-profil">Kembali</a>
                    @endif
                    <button type="submit" class="btn-simpan-profil">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function previewFoto(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = e => {
                    const img = document.getElementById('previewImg');
                    const ph  = document.getElementById('previewPlaceholder');
                    img.src = e.target.result;
                    img.style.display = 'block';
                    if (ph) ph.style.display = 'none';
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>
