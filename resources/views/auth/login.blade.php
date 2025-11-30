<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SehatSaji</title>
    
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>

    <div class="login-container">
        <div class="login-form-section">
            <div class="form-wrapper">
                <div class="logo-container">
                    <img src="{{ asset('images/logo.png') }}" alt="SehatSaji Logo" class="logo">
                    <h1>Login</h1>
                    <p>Selamat Datang Kembali! Silahkan Login untuk melanjutkan.</p>
                </div>

                <form action="{{ url('/admin/login') }}" method="POST">
                    @if($errors->any())
                        <div style="color: red; margin-bottom: 15px; text-align:center;">
                            {{ $errors->first() }}
                        </div>
                    @endif
                    @csrf
                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" value="" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <div class="password-wrapper">
                            <input type="password" id="password" name="password" value="" required>
                            <i class="fa-solid fa-eye-slash" id="togglePassword"></i>
                        </div>
                    </div>

                    <div class="options">
                        <div class="remember-me">
                            <input type="checkbox" id="remember">
                            <label for="remember">Remember me</label>
                        </div>
                    </div>
                    
                    <button type="submit" class="login-btn">Log in</button>
                </form>
            </div>
        </div>

        <div class="login-illustration-section">
            <img src="{{ asset('images/illustration.png') }}" alt="Illustration of a person working" class="illustration">
        </div>
    </div>

    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const password = document.querySelector('#password');

        togglePassword.addEventListener('click', function (e) {
            // toggle the type attribute
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            // toggle the icon
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });
    </script>

</body>
</html>