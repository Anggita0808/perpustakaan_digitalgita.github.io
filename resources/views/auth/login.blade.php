<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - iPerpus</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body class="auth-body">
    <div class="auth-card">
        <h2>Login</h2>
        <p class="sub">Masuk ke akun iPerpus Anda</p>

        @if ($errors->any())
            <div class="error-msg">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="email@contoh.com" required autofocus>
            <label>Password</label>
            <input type="password" name="password" placeholder="Password" required>
            <label class="remember">
                <input type="checkbox" name="remember"> Ingat saya
            </label>
            <button type="submit">Masuk</button>
        </form>

        <div class="auth-footer-text">
            Belum punya akun? <a href="{{ route('register') }}">Daftar</a>
        </div>
    </div>
</body>
</html>
