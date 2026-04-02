<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Petugas - iPerpus</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/dark.css') }}">
</head>
<body>
<div class="admin-layout">
    @include('partials.sidebar-kepala')
    <div class="admin-main">
        <div class="topbar">
            <span class="topbar-title">Kelola Petugas</span>
            <div class="topbar-right">
                <div class="topbar-user">
                    <div class="user-avatar-placeholder">{{ strtoupper(substr(Auth::user()->name,0,1)) }}</div>
                    <span>{{ Auth::user()->name }}</span>
                </div>
            </div>
        </div>
        <div class="admin-content">
            @if (session('success'))<div class="alert-success-dark">{{ session('success') }}</div>@endif
            @if ($errors->any())<div class="alert-error-dark">{{ $errors->first() }}</div>@endif

            <div class="form-dark-card">
                <h3>Tambah Akun Petugas</h3>
                <form method="POST" action="{{ route('kepala.petugas.store') }}">
                    @csrf
                    <div class="form-row-dark">
                        <div><label>Nama Petugas</label><input type="text" name="name" value="{{ old('name') }}" placeholder="Nama lengkap" required></div>
                        <div><label>Email</label><input type="email" name="email" value="{{ old('email') }}" placeholder="email@contoh.com" required></div>
                        <div><label>Password</label><input type="password" name="password" placeholder="Password" required></div>
                        <div style="display:flex;align-items:flex-end;">
                            <button type="submit" class="btn-dark-primary">+ Tambah</button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="table-dark-card">
                <table>
                    <thead><tr><th>#</th><th>Nama</th><th>Email</th><th>Dibuat</th><th>Password</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @forelse ($petugas as $i => $p)
                        <tr>
                            <td>{{ $i+1 }}</td>
                            <td>{{ $p->name }}</td>
                            <td>{{ $p->email }}</td>
                            <td>{{ $p->created_at->format('d/m/Y') }}</td>
                            <td>
                                <button class="btn-dark-info" data-name="{{ $p->name }}" data-pass="{{ $p->plain_password ?? '(tersembunyi)' }}" onclick="showPass(this)">
                                    <i class="fas fa-eye"></i> Lihat
                                </button>
                            </td>
                            <td>
                                <div class="aksi-dark">
                                    <button class="btn-dark-success" data-name="{{ $p->name }}" data-email="{{ $p->email }}" data-date="{{ $p->created_at->format('d/m/Y') }}" onclick="showAccount(this)">
                                        <i class="fas fa-user"></i> Akun
                                    </button>
                                    <form method="POST" action="{{ route('kepala.petugas.destroy', $p->id) }}" onsubmit="return confirm('Hapus petugas ini?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-dark-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="6" class="td-empty-dark">Belum ada petugas terdaftar.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="admin-footer"><span>&copy; {{ date('Y') }} iPerpus</span></div>
    </div>
</div>

<div class="modal-overlay" id="modalAccount">
    <div class="modal-dark">
        <h4><i class="fas fa-user" style="color:#3498db;"></i> Info Akun Petugas</h4>
        <div class="modal-dark-row">
            <div class="modal-dark-item"><label>Nama</label><span id="accName"></span></div>
            <div class="modal-dark-item"><label>Email</label><span id="accEmail"></span></div>
            <div class="modal-dark-item"><label>Dibuat</label><span id="accDate"></span></div>
        </div>
        <button class="btn-close-dark" onclick="closeModal('modalAccount')">Tutup</button>
    </div>
</div>
<div class="modal-overlay" id="modalPass">
    <div class="modal-dark">
        <h4><i class="fas fa-lock" style="color:#e74c3c;"></i> Password Petugas</h4>
        <div class="modal-dark-row">
            <div class="modal-dark-item"><label>Nama</label><span id="passName"></span></div>
            <div class="modal-dark-item"><label>Password</label>
                <div class="pass-field-dark">
                    <span id="passValue"></span>
                    <button class="btn-eye-dark" onclick="togglePassView()"><i class="fas fa-eye-slash" id="eyeIcon"></i></button>
                </div>
            </div>
        </div>
        <button class="btn-close-dark" onclick="closeModal('modalPass')">Tutup</button>
    </div>
</div>
<script>
    let plainPass='',passVisible=false;
    function showAccount(btn){document.getElementById('accName').textContent=btn.dataset.name;document.getElementById('accEmail').textContent=btn.dataset.email;document.getElementById('accDate').textContent=btn.dataset.date;document.getElementById('modalAccount').classList.add('active');}
    function showPass(btn){plainPass=btn.dataset.pass;passVisible=false;document.getElementById('passName').textContent=btn.dataset.name;document.getElementById('passValue').textContent='••••••••';document.getElementById('eyeIcon').className='fas fa-eye-slash';document.getElementById('modalPass').classList.add('active');}
    function togglePassView(){passVisible=!passVisible;document.getElementById('passValue').textContent=passVisible?plainPass:'••••••••';document.getElementById('eyeIcon').className=passVisible?'fas fa-eye':'fas fa-eye-slash';}
    function closeModal(id){document.getElementById(id).classList.remove('active');}
</script>
</body>
</html>
