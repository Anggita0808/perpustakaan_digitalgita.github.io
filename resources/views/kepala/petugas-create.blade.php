<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Petugas - iPerpus</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #d8ecd8; min-height: 100vh; padding: 30px 20px; }

        .greeting {
            background: #e8f5e8; border-radius: 8px; padding: 14px 20px;
            font-size: 15px; font-weight: 500; color: #2d5a2d;
            margin-bottom: 24px; max-width: 860px; margin-left: auto; margin-right: auto;
        }

        .card {
            background: #f0f7f0; border-radius: 12px; padding: 30px 36px;
            max-width: 860px; margin: 0 auto;
            box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        }

        /* FOTO */
        .foto-wrap { display: flex; flex-direction: column; align-items: flex-start; margin-bottom: 24px; }
        .foto-preview {
            width: 90px; height: 90px; border-radius: 50%;
            background: #b0b0b0; display: flex; align-items: center; justify-content: center;
            overflow: hidden; margin-bottom: 8px;
        }
        .foto-preview img { width: 100%; height: 100%; object-fit: cover; }
        .foto-preview i { font-size: 44px; color: #fff; }
        .btn-upload {
            padding: 5px 16px; background: #2e7d32; color: #fff;
            border-radius: 4px; font-size: 12px; font-weight: 500;
            cursor: pointer; border: none; font-family: 'Poppins', sans-serif;
        }
        input[type=file] { display: none; }

        /* FORM GRID */
        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 16px 32px; }

        .form-group { display: flex; flex-direction: column; gap: 5px; }
        .form-group label { font-size: 13px; font-weight: 500; color: #2d5a2d; }
        .form-group input,
        .form-group select,
        .form-group textarea {
            padding: 9px 12px; border: 1px solid #c8e0c8;
            border-radius: 6px; font-size: 13px;
            font-family: 'Poppins', sans-serif;
            background: #fff; outline: none;
            transition: border-color .2s;
        }
        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus { border-color: #2e7d32; }
        .form-group textarea { resize: vertical; min-height: 90px; }

        /* password toggle */
        .pass-wrap { position: relative; }
        .pass-wrap input { width: 100%; padding-right: 36px; }
        .pass-toggle {
            position: absolute; right: 10px; top: 50%;
            transform: translateY(-50%); cursor: pointer;
            color: #2e7d32; font-size: 14px; background: none; border: none;
        }

        /* date icon */
        input[type=date]::-webkit-calendar-picker-indicator { cursor: pointer; color: #2e7d32; }

        /* span full width */
        .full { grid-column: 1 / -1; }

        /* BUTTONS */
        .btn-row { display: flex; justify-content: space-between; margin-top: 28px; }
        .btn-kembali {
            padding: 10px 32px; background: #b0b0b0; color: #fff;
            border: none; border-radius: 6px; font-size: 14px; font-weight: 600;
            font-family: 'Poppins', sans-serif; cursor: pointer; text-decoration: none;
            display: inline-flex; align-items: center;
        }
        .btn-kembali:hover { background: #999; }
        .btn-buat {
            padding: 10px 32px; background: #2e7d32; color: #fff;
            border: none; border-radius: 6px; font-size: 14px; font-weight: 600;
            font-family: 'Poppins', sans-serif; cursor: pointer;
        }
        .btn-buat:hover { background: #1b5e20; }

        .alert-error {
            background: #fef2f2; border: 1px solid #fecaca; border-radius: 6px;
            padding: 8px 12px; font-size: 12px; color: #dc2626; margin-bottom: 16px;
        }
    </style>
</head>
<body>

    <div class="greeting">
        Halo, {{ Auth::user()->name }} 👋
    </div>

    <div class="card">

        @if ($errors->any())
            <div class="alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('kepala.petugas.store') }}" enctype="multipart/form-data">
            @csrf

            {{-- FOTO --}}
            <div class="foto-wrap">
                <div class="foto-preview" id="fotoPreview">
                    <i class="fas fa-user"></i>
                </div>
                <label for="foto" class="btn-upload">Upload File</label>
                <input type="file" name="foto" id="foto" accept="image/*" onchange="previewFoto(this)">
            </div>

            {{-- FORM FIELDS --}}
            <div class="form-grid">
                <div class="form-group">
                    <label>Username*</label>
                    <input type="text" name="username" value="{{ old('username') }}" placeholder="Username" required>
                </div>
                <div class="form-group">
                    <label>Nama Lengkap*</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama lengkap" required>
                </div>

                <div class="form-group">
                    <label>Email*</label>
                    <input type="email" name="email" value="{{ old('email') }}" placeholder="email@contoh.com" required>
                </div>
                <div class="form-group">
                    <label>Nomer Induk*</label>
                    <input type="text" name="nomer_induk" value="{{ old('nomer_induk') }}" placeholder="Nomor induk" required>
                </div>

                <div class="form-group">
                    <label>No. Telp*</label>
                    <input type="text" name="no_telp" value="{{ old('no_telp') }}" placeholder="08xxxxxxxxxx" required>
                </div>
                <div class="form-group">
                    <label>Jenis Kelamin*</label>
                    <select name="jenis_kelamin" required>
                        <option value="">-- Pilih --</option>
                        <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki - laki</option>
                        <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Password*</label>
                    <div class="pass-wrap">
                        <input type="password" name="password" id="password" placeholder="Masukan password" required>
                        <button type="button" class="pass-toggle" onclick="togglePass()">
                            <i class="fas fa-chevron-down" id="passIcon"></i>
                        </button>
                    </div>
                </div>
                <div class="form-group">
                    <label>Tanggal Lahir*</label>
                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" required>
                </div>

                <div class="form-group full">
                    <label>Alamat Lengkap*</label>
                    <textarea name="alamat" placeholder="Alamat lengkap" required>{{ old('alamat') }}</textarea>
                </div>
            </div>

            <div class="btn-row">
                <a href="{{ route('kepala.petugas') }}" class="btn-kembali">Kembali</a>
                <button type="submit" class="btn-buat">Buat Akun</button>
            </div>

        </form>
    </div>

    <script>
        function previewFoto(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = e => {
                    document.getElementById('fotoPreview').innerHTML =
                        `<img src="${e.target.result}" alt="foto">`;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function togglePass() {
            const input = document.getElementById('password');
            const icon  = document.getElementById('passIcon');
            if (input.type === 'password') {
                input.type = 'text';
                icon.className = 'fas fa-chevron-up';
            } else {
                input.type = 'password';
                icon.className = 'fas fa-chevron-down';
            }
        }
    </script>
</body>
</html>
