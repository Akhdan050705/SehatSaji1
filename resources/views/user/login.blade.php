<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SehatSaji</title>
    <link rel="stylesheet" href="{{ asset('user/css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script> {{-- Font Awesome untuk ikon --}}
</head>
<body class="auth-body">
    <div class="auth-card">
        <img src="{{ asset('images/logo.png') }}" alt="SehatSaji Logo" class="logo">
        <h2>Login Your Account</h2>
        
        <a href="{{ route('google.redirect') }}" class="social-login-btn google">
            <img src="https://www.google.com/favicon.ico" alt="Google Icon">
            Lanjutkan Dengan Google
        </a>

        <div class="separator">
            <span>OR</span>
        </div>

        <form action="{{ route('user.login.submit') }}" method="POST">
            @csrf {{-- PASTIKAN BARIS INI ADA --}}

            <div class="input-group">
                <input type="email" name="email" placeholder="Masukkan Email Anda" required>
            </div>
            <div class="input-group">
                <input type="password" name="password" placeholder="Masukkan Password" required>
            </div>
            <button type="submit" class="auth-btn">LOGIN</button>
        </form>

        <a href="{{ route('user.guest') }}" class="guest-link">Use Guest Account</a>
        <p class="switch-form">
            Tidak punya akun? <a href="{{ route('user.signup') }}">Create Your Account</a>
        </p>
    </div>
@include('sweetalert::alert')
</body>
</html>