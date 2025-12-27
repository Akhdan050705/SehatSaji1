<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>SehatSaji - Katering Sehat</title>
    <link rel="stylesheet" href="{{ asset('user/css/style.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/styles.min.css') }}" />
    
    @stack('styles')
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="{{ Request::route()->getName() === 'user.home' ? 'home-body' : '' }}">
    
    <header class="main-header @if(Request::route()->getName() !== 'user.home') header-solid @endif">
        <div class="container header-container">
            <nav class="nav-left">
                <a href="{{ route('user.about') }}">About Us</a>
                <a href="{{ route('user.services') }}">Service</a>
                <a href="{{ route('user.menu') }}">Menu</a>
                <a href="{{ route('user.gallery') }}">Gallery</a>
            </nav>
            <div class="logo-center">
                <a href="{{ route('user.home') }}">
                    @if(Request::route()->getName() !== 'user.home')
                        <img src="{{ asset('images/logo.png') }}" alt="SehatSaji Logo"> {{-- Logo Berwarna --}}
                    @else
                        <img src="{{ asset('images/logo-white.png') }}" alt="SehatSaji Logo"> {{-- Logo Putih --}}
                    @endif
                </a>
            </div>
            <nav class="nav-right">
                <a href="{{ route('blog.index') }}">Blog</a>
                {{-- <a href="{{ route('user.order.detail') }}">Pesanan</a> --}}
                <a href="{{ route('user.konsultasi') }}">Konsultasi Ahli Gizi</a>
                
                @if (session()->has('pelanggan_id'))
                    
                    <div class="dropdown">
                        <a href="#" class="user-profile dropdown-toggle" id="userDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="ti ti-user-circle"></i>
                        </a>
                        
                        <ul class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                            <li>
                                <div class="dropdown-header">
                                    Halo, <strong>{{ session('pelanggan_nama') }}</strong>
                                </div>
                            </li>
                            <li><a style="color: black" class="dropdown-item" href="{{ route('user.profile') }}">Biodata</a></li>
                            <li><a style="color: black" class="dropdown-item" href="{{ route('user.orders.index') }}">Pesananku</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                {{-- Form sekarang membungkus tombol yang sudah diberi class dropdown-item --}}
                                <form action="{{ route('user.logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>

                @else
                    <a href="{{ route('user.login') }}" class="login-btn">Login</a>
                @endif
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>
    
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
    <!--Start of Tawk.to Script-->
    
    
    @include('sweetalert::alert')
    @yield('scripts')
    @stack('scripts')

</body>
</html>