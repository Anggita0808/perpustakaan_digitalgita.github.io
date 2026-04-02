<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Profile - iPerpus</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dark.css') }}">
</head>
<body>
<div class="admin-layout">
    @include('partials.sidebar-petugas')
    <div class="admin-main">
        <div class="topbar">
            <span class="topbar-title">Edit Profile</span>
            <div class="topbar-right">
                <div class="topbar-user">
                    <div class="user-avatar-placeholder">{{ strtoupper(substr(Auth::user()->name,0,1)) }}</div>
                    <span>{{ Auth::user()->name }}</span>
                </div>
            </div>
        </div>
        <div class="admin-content">
            @if($errors->any())<div class="alert-error-dark">{{ $errors->first() }}</div>@endif
            <div class="edit-dark-card">
                <form method="POST" action="{{ route('petugas.profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="edit-dark-foto-wrap">
                        <div class="edit-dark-foto-preview" id="fotoPreview">
                            @if($user->foto)
                                <img src="{{ asset('storage/'.$user->foto) }}" id="previewImg" style="width:100%;height:100%;object-fit:cover;border-radius:50%;">
                            @else
                                <i class="fas fa-user" id="previewIcon" style="font-size:36px;color:#555;"></i>
                                <img id="previewImg" src="" style="display:none;width:100%;height:100%;object-fit:cover;border-radius:50%;">
                            @endif
                        </div>
                        <label for="fotoInput" class="btn-dark-primary" style="cursor:pointer;font-size:12px;padding:6px 14px;">Upload File</label>
                        <input type="file" name="foto" id="fotoInput" accept="image/*" style="display:none;" onchange="previewFoto(this)">
                    </div>

                    <div class="edit-dark-grid">
                        <div class="edit-dark-field"><label>Username*</label><input type="text" name="username" value="{{ old('username',$user->username) }}" required></div>
                        <div class="edit-dark-field"><label>Nama Lengkap*</label><input type="text" name="name" value="{{ old('name',$user->name) }}" required></div>
                        <div class="edit-dark-field"><label>Email*</label><input type="email" name="email" value="{{ old('email',$user->email) }}" required></div>
                        <div class="edit-dark-field"><label>Nomer Induk*</label><input type="text" name="nomer_induk" value="{{ old('nomer_induk',$user->nomer_induk) }}" required></div>
                        <div class="edit-dark-field"><label>No. Telp*</label><input type="text" name="no_telp" value="{{ old('no_telp',$user->no_telp) }}" required></div>
                        <div class="edit-dark-field"><label>Jenis Kelamin*</label>
                            <select name="jenis_kelamin" required>
                                <option value="">-- Pilih --</option>
                                <option value="Laki-laki" {{ old('jenis_kelamin',$user->jenis_kelamin)=='Laki-laki'?'selected':'' }}>Laki-laki</option>
                                <option value="Perempuan" {{ old('jenis_kelamin',$user->jenis_kelamin)=='Perempuan'?'selected':'' }}>Perempuan</option>
                            </select>
                        </div>
                        <div class="edit-dark-field"><label>Tanggal Lahir*</label><input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir',$user->tanggal_lahir) }}" required></div>
                        <div class="edit-dark-field"><label>Alamat*</label><textarea name="alamat" rows="3" required>{{ old('alamat',$user->alamat) }}</textarea></div>
                    </div>

                    <div class="edit-dark-btns">
                        <a href="{{ route('petugas.profile') }}" class="btn-dark-secondary">Kembali</a>
                        <button type="submit" class="btn-dark-primary">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
        <div class="admin-footer"><span>&copy; {{ date('Y') }} iPerpus</span></div>
    </div>
</div>
<script>
function previewFoto(input){if(input.files&&input.files[0]){const r=new FileReader();r.onload=e=>{const img=document.getElementById('previewImg');const ic=document.getElementById('previewIcon');img.src=e.target.result;img.style.display='block';if(ic)ic.style.display='none';};r.readAsDataURL(input.files[0]);}}
</script>
</body>
</html>
