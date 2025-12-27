<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - SehatSaji</title>
    <link rel="stylesheet" href="{{ asset('user/css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body class="auth-body">

    <div class="auth-card">
        <img src="{{ asset('images/logo.png') }}" alt="SehatSaji Logo" class="logo">
        <h2>Create Your Account</h2>

        {{-- Tampilkan Error Validasi --}}
        @if ($errors->any())
            <div style="color: red; margin-bottom: 15px; font-size: 14px;">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- PERBAIKAN FORM --}}
        <form action="{{ route('user.signup.process') }}" method="POST">
            @csrf
            
            <div class="input-group">
                {{-- Ubah name="name" jadi name="nama_lengkap" --}}
                <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" value="{{ old('nama_lengkap') }}" required>
            </div>
            
            <div class="input-group">
                <input type="email" name="email" placeholder="Masukkan Email Anda" value="{{ old('email') }}" required>
            </div>

            {{-- Tambahan Kolom Telepon (Penting untuk Midtrans) --}}
            <div class="input-group">
                <input type="text" name="nomor_telepon" placeholder="Nomor WhatsApp / Telepon" value="{{ old('nomor_telepon') }}" required>
            </div>

            <div class="input-group">
                <input type="password" name="password" placeholder="Buat Password" required>
            </div>
            
            <div class="input-group">
                <input type="password" name="password_confirmation" placeholder="Konfirmasi Password" required>
            </div>

            <button type="submit" class="auth-btn">SIGN UP</button>
        </form>

        <p class="switch-form">
            Sudah punya akun? <a href="{{ route('user.login') }}">Login</a>
        </p>
    </div>

</body>
</html>