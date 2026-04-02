<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Buku - iPerpus</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dark.css') }}">
</head>
<body>
<div class="admin-layout">
    @include('partials.sidebar-petugas')
    <div class="admin-main">
        <div class="topbar">
            <span class="topbar-title">Tambah Buku</span>
            <div class="topbar-right">
                <div class="topbar-user">
                    <div class="user-avatar-placeholder">{{ strtoupper(substr(Auth::user()->name,0,1)) }}</div>
                    <span>{{ Auth::user()->name }}</span>
                </div>
            </div>
        </div>
        <div class="admin-content">
            @if($errors->any())<div class="alert-error-dark">{{ $errors->first() }}</div>@endif
            <div class="tambah-dark-card">
                <form method="POST" action="{{ route('petugas.buku.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="tambah-dark-layout">
                        <div class="upload-dark-area" id="uploadArea" onclick="document.getElementById('coverInput').click()">
                            <div class="upload-dark-preview" id="uploadPreview">
                                <i class="fas fa-book-open upload-dark-icon"></i>
                                <p class="upload-dark-text">Letakkan File Di Sini</p>
                                <p class="upload-dark-or">Atau</p>
                                <label class="btn-upload-dark">Upload File</label>
                                <p class="upload-dark-note">Hanya Mendukung Png, Jpg, Jpeg</p>
                            </div>
                            <img id="previewImg" src="" alt="" style="display:none;width:100%;height:100%;object-fit:cover;border-radius:8px;">
                        </div>
                        <input type="file" name="cover" id="coverInput" accept="image/*" style="display:none;" onchange="previewCover(this)">
                        <div class="tambah-dark-fields">
                            <div class="edit-dark-field"><label>Kode Buku*</label><input type="text" name="kode_buku" value="{{ old('kode_buku') }}" placeholder="Kode buku" required></div>
                            <div class="edit-dark-field"><label>Penulis*</label><input type="text" name="penulis" value="{{ old('penulis') }}" placeholder="Penulis" required></div>
                            <div class="edit-dark-field"><label>Tahun Terbit*</label><input type="date" name="tahun_terbit" value="{{ old('tahun_terbit') }}" required></div>
                            <div class="edit-dark-field"><label>Judul Buku*</label><input type="text" name="judul" value="{{ old('judul') }}" placeholder="Judul buku" required></div>
                            <div class="edit-dark-field"><label>Stok Buku*</label><input type="number" name="stok" value="{{ old('stok') }}" placeholder="Stok" min="0" required></div>
                            <div class="edit-dark-btns">
                                <a href="{{ route('petugas.buku') }}" class="btn-dark-secondary">Kembali</a>
                                <button type="submit" class="btn-dark-primary">Tambahkan Buku</button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <div class="admin-footer"><span>&copy; {{ date('Y') }} iPerpus</span></div>
    </div>
</div>
<script>
function previewCover(input){if(input.files&&input.files[0]){const r=new FileReader();r.onload=e=>{document.getElementById('previewImg').src=e.target.result;document.getElementById('previewImg').style.display='block';document.getElementById('uploadPreview').style.display='none';};r.readAsDataURL(input.files[0]);}}
</script>
</body>
</html>
