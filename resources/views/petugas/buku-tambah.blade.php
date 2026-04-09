<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Buku - Library</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/dark.css') }}">
</head>
<body>
<div class="admin-layout">
    @include('partials.sidebar-petugas')
    <div class="admin-main">
        <div class="topbar">
            <span class="topbar-title">Tambah Buku Baru</span>
            <div class="topbar-right">
                <span>{{ Auth::user()->name }} | Petugas</span>
            </div>
        </div>
        <div class="admin-content">
            @if($errors->any())<div class="alert-error-dark">{{ $errors->first() }}</div>@endif

            <div class="table-dark-card" style="padding:20px;">
                <h3 style="font-size:14px;font-weight:700;color:#1a2a5e;margin-bottom:16px;border-bottom:2px solid #b8c8f0;padding-bottom:8px;">
                    Form Tambah Buku
                </h3>
                <form method="POST" action="{{ route('petugas.buku.store') }}" enctype="multipart/form-data">
                    @csrf
                    <table style="width:100%;border-collapse:collapse;font-size:13px;">
                        <tbody>
                            <tr>
                                <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;width:180px;">Kode Buku *</td>
                                <td style="padding:8px 12px;border:1px solid #b8c8f0;"><input type="text" name="kode_buku" value="{{ old('kode_buku') }}" style="width:100%;padding:6px 8px;border:1px solid #b8c8f0;font-family:Poppins,sans-serif;font-size:13px;" required></td>
                                <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;width:180px;">Judul Buku *</td>
                                <td style="padding:8px 12px;border:1px solid #b8c8f0;"><input type="text" name="judul" value="{{ old('judul') }}" style="width:100%;padding:6px 8px;border:1px solid #b8c8f0;font-family:Poppins,sans-serif;font-size:13px;" required></td>
                            </tr>
                            <tr>
                                <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;">Penulis *</td>
                                <td style="padding:8px 12px;border:1px solid #b8c8f0;"><input type="text" name="penulis" value="{{ old('penulis') }}" style="width:100%;padding:6px 8px;border:1px solid #b8c8f0;font-family:Poppins,sans-serif;font-size:13px;" required></td>
                                <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;">Tahun Terbit *</td>
                                <td style="padding:8px 12px;border:1px solid #b8c8f0;"><input type="date" name="tahun_terbit" value="{{ old('tahun_terbit') }}" style="width:100%;padding:6px 8px;border:1px solid #b8c8f0;font-family:Poppins,sans-serif;font-size:13px;" required></td>
                            </tr>
                            <tr>
                                <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;">Stok Buku *</td>
                                <td style="padding:8px 12px;border:1px solid #b8c8f0;"><input type="number" name="stok" value="{{ old('stok') }}" min="0" style="width:100%;padding:6px 8px;border:1px solid #b8c8f0;font-family:Poppins,sans-serif;font-size:13px;" required></td>
                                <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;">Cover Buku</td>
                                <td style="padding:8px 12px;border:1px solid #b8c8f0;"><input type="file" name="cover" accept="image/*" onchange="previewCover(this)"></td>
                            </tr>
                            <tr>
                                <td style="padding:8px 12px;border:1px solid #b8c8f0;background:#eef3fc;font-weight:600;">Preview Cover</td>
                                <td colspan="3" style="padding:8px 12px;border:1px solid #b8c8f0;">
                                    <img id="previewImg" src="" alt="" style="display:none;width:80px;height:100px;object-fit:cover;border:1px solid #b8c8f0;">
                                    <span id="noPreview" style="font-size:12px;color:#aaa;">Belum ada gambar dipilih</span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <div style="margin-top:14px;display:flex;justify-content:space-between;">
                        <a href="{{ route('petugas.buku') }}" class="btn-dark-secondary">&laquo; Kembali</a>
                        <button type="submit" class="btn-dark-primary">Tambahkan Buku</button>
                    </div>
                </form>
            </div>
        </div>
</div>
</div>
<script>
function previewCover(input){
    if(input.files&&input.files[0]){
        const r=new FileReader();
        r.onload=e=>{
            document.getElementById('previewImg').src=e.target.result;
            document.getElementById('previewImg').style.display='block';
            document.getElementById('noPreview').style.display='none';
        };
        r.readAsDataURL(input.files[0]);
    }
}
</script>
</body>
</html>
