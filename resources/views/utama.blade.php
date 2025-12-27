<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>SehatSaji - Katering Sehat Bersama Kami</title>
  <link rel="shortcut icon" type="image/png" href="{{ asset('assets/images/logos/favicon.png') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/styles.min.css') }}" />
  <link rel="stylesheet" href="https://cdn.datatables.net/2.0.8/css/dataTables.bootstrap5.css" />
  <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />

  @vite(['resources/css/app.css', 'resources/js/app.js'])

  {{-- Style Sidebar (Flexbox) --}}
  <style>
    .left-sidebar > div {
        display: flex;
        flex-direction: column;
        height: 100%;
    }
    .scroll-sidebar {
        flex-grow: 1;
        overflow-y: auto;
        height: auto !important;
    }
    .sidebar-footer {
        flex-shrink: 0;
        border-top: 1px solid #ebf1f6;
        background-color: #fff;
        padding: 20px;
    }
    .btn-logout-icon {
        border: none;
        background: transparent;
        transition: all 0.3s ease;
    }
    .btn-logout-icon:hover {
        color: #fa896b !important;
        background-color: #fdede8;
        border-radius: 50%;
        transform: scale(1.1);
    }
  </style>
</head>

<body>
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full" data-sidebar-position="fixed" data-header-position="fixed">
    
    <aside class="left-sidebar">
      <div>
        
        <div class="brand-logo d-flex align-items-center justify-content-between">
          <a href="{{ route('dashboard') }}" class="text-nowrap logo-img">
            <img src="{{ asset('images/logo.png') }}" width="180" alt="My Logo" />
          </a>
          <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
            <i class="ti ti-x fs-8"></i>
          </div>
        </div>

        <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
          <ul id="sidebarnav">
            <li class="nav-small-cap">
              <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
              <span class="hide-menu">Home</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="{{ route('dashboard') }}" aria-expanded="false">
                <span><i class="ti ti-layout-dashboard"></i></span>
                <span class="hide-menu">Dashboard</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="{{ route('kategori.index') }}" aria-expanded="false">
                <span><i class="ti ti-category"></i></span> 
                <span class="hide-menu">Kategori Produk</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="{{ route('produk.index') }}" aria-expanded="false">
                <span><i class="ti ti-shopping-cart"></i></span>
                <span class="hide-menu">Produk</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="{{ route('pelanggan.index') }}" aria-expanded="false">
                <span><i class="ti ti-user"></i></span>
                <span class="hide-menu">Pelanggan</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="{{ route('pemesanan.index') }}" aria-expanded="false">
                <span><i class="ti ti-file-invoice"></i></span>
                <span class="hide-menu">Pemesanan</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="{{ route('admin.chat.index') }}" aria-expanded="false">
                <span><i class="ti ti-message-dots"></i></span> 
                <span class="hide-menu">Chat</span>
              </a>
            </li>
          </ul>
        </nav>

        <div class="sidebar-footer">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-3">
                    <img src="{{ asset('assets/images/profile/user-1.jpg') }}" alt="" width="45" height="45" class="rounded-circle">
                    <div style="line-height: 1.2;">
                        <h6 class="mb-0 fw-semibold fs-3 text-dark">{{ session('admin_nama') ?? 'Administrator' }}</h6>
                        <small class="text-muted fs-2">Admin</small>
                    </div>
                </div>

                {{-- FORM HIDDEN (Untuk Submit Logout) --}}
                <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>

                {{-- BUTTON TRIGGER (Hanya memanggil JS) --}}
                <button type="button" id="btn-logout-trigger" class="btn-logout-icon p-2 text-dark" title="Logout">
                    <i class="ti ti-logout fs-6"></i>
                </button>
            </div>
        </div>

      </div>
    </aside>

    <div class="body-wrapper">
      <header class="app-header">
        <nav class="navbar navbar-expand-lg navbar-light">
          <ul class="navbar-nav">
            <li class="nav-item d-block d-xl-none">
              <a class="nav-link sidebartoggler nav-icon-hover" id="headerCollapse" href="javascript:void(0)">
                <i class="ti ti-menu-2"></i>
              </a>
            </li>
          </ul>
        </nav>
      </header>

      <div class="container-fluid">
        @yield('content')
        <div class="py-6 px-6 text-center footer">
          <p class="mb-0 fs-4">Design and Developed by <a href="#" target="_blank" class="pe-1 text-primary text-decoration-underline">SehatSaji</a></p>
        </div>
      </div>
    </div>
  </div>

  <script src="{{ asset('assets/libs/jquery/dist/jquery.min.js') }}"></script>
  <script src="{{ asset('assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets/js/sidebarmenu.js') }}"></script>
  <script src="{{ asset('assets/js/app.min.js') }}"></script>
  <script src="{{ asset('assets/libs/simplebar/dist/simplebar.js') }}"></script>
  
  {{-- Tambahkan SweetAlert2 JS CDN (Wajib ada untuk trigger klik manual) --}}
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  
  {{-- Alert Bawaan Package (Session Flash) --}}
  @include('sweetalert::alert')

  <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
  <script src="https://js.pusher.com/8.2.0/pusher.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.11.2/dist/echo.iife.js"></script>
  <script src="https://cdn.datatables.net/2.0.8/js/dataTables.js"></script>
  <script src="https://cdn.datatables.net/2.0.8/js/dataTables.bootstrap5.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/cleave.js@1.6.0/dist/cleave.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
  
  {{-- SCRIPT KHUSUS LOGOUT --}}
  <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Ambil elemen tombol dan form
        const btnLogout = document.getElementById('btn-logout-trigger');
        const formLogout = document.getElementById('logout-form');

        if(btnLogout) {
            btnLogout.addEventListener('click', function(e) {
                e.preventDefault(); // Mencegah aksi default

                // Tampilkan SweetAlert Konfirmasi
                Swal.fire({
                    title: 'Ingin keluar?',
                    text: "Anda akan mengakhiri sesi ini.",
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#5D87FF', // Warna Primary Template Anda
                    cancelButtonColor: '#d33',
                    confirmButtonText: 'Ya, Logout',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Animasi "Goodbye" sebelum submit
                        let timerInterval;
                        Swal.fire({
                            title: 'Sampai Jumpa!',
                            html: 'Sedang mengeluarkan akun...',
                            timer: 1500, // Waktu delay sebelum redirect
                            timerProgressBar: true,
                            didOpen: () => {
                                Swal.showLoading();
                            },
                            willClose: () => {
                                clearInterval(timerInterval);
                            }
                        }).then((result) => {
                            // Setelah alert loading selesai, baru submit form
                            formLogout.submit();
                        });
                    }
                });
            });
        }
    });
  </script>

  @yield('scripts')

</body>
</html>