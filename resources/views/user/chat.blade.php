@extends('user.layouts.app')

@push('styles')
<style>
    /* 1. RESET LAYOUT HALAMAN INI */
    .page-content {
        margin: 0 !important;        /* Hapus margin kiri bekas sidebar */
        padding: 0 !important;       /* Hapus padding bawaan template */
        width: 100% !important;      /* Paksa lebar penuh */
        max-width: 100% !important; 
        min-height: 80vh;            /* Minimal setinggi layar */
        display: flex;               /* Gunakan Flexbox */
        align-items: center;         /* Tengahkan Vertikal */
        justify-content: center;     /* Tengahkan Horizontal */
        background-color: #f8f9fa;   /* Warna background */
    }

    /* 2. Hero Section agar menyesuaikan flex container */
    .consultation-hero {
        width: 100%;
        display: flex;
        justify-content: center;
        padding: 20px;
    }

    /* 3. Card Styling (Tetap sama, dipercantik sedikit) */
    .consultation-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 15px 50px rgba(0,0,0,0.05); /* Shadow lebih halus */
        padding: 60px 40px;
        max-width: 900px;
        width: 100%;
        position: relative;
        overflow: hidden;
        margin: 0 auto; /* Pastikan card di tengah container */
    }

    .consultation-image {
        max-width: 75%; /* Sedikit dikecilkan agar proporsional */
        height: auto;
        border-radius: 15px;
        margin-bottom: 25px;
    }

    /* Tombol & Elemen Lain */
    .btn-consult-trigger {
        background-color: #3B8C6E;
        color: white;
        padding: 12px 40px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 16px;
        border: none;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(59, 140, 110, 0.4);
    }
    
    .btn-consult-trigger:hover {
        background-color: #2a6650;
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(59, 140, 110, 0.6);
        color: white;
    }

    .status-dot {
        height: 10px; width: 10px;
        background-color: #28a745;
        border-radius: 50%;
        display: inline-block;
        margin-right: 6px;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0% { box-shadow: 0 0 0 0 rgba(40, 167, 69, 0.7); }
        70% { box-shadow: 0 0 0 10px rgba(40, 167, 69, 0); }
        100% { box-shadow: 0 0 0 0 rgba(40, 167, 69, 0); }
    }
</style>
@endpush

@section('content')
{{-- Tidak perlu ada div container tambahan di sini karena .page-content sudah jadi flex container --}}
<section class="consultation-hero">
    <div class="consultation-card">
        <div class="row align-items-center justify-content-center">
            
            {{-- Kolom Kiri: Ilustrasi (Centered) --}}
            <div class="col-md-5 text-center">
                <img src="{{ asset('user/images/doctor-illustration.png') }}" 
                     onerror="this.src='https://img.freepik.com/free-vector/doctor-character-background_1270-84.jpg?w=740'" 
                     alt="Ahli Gizi SehatSaji" 
                     class="consultation-image">
            </div>

            {{-- Kolom Kanan: Teks (Centered) --}}
            <div class="col-md-7 text-center">
                <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill mb-3">
                    <span class="status-dot"></span> Online Sekarang
                </span>
                
                <h2 class="fw-bold mb-3" style="color: #333;">Konsultasi Gizi Eksklusif</h2>
                
                <p class="text-muted mb-4 px-md-4" style="font-size: 16px; line-height: 1.6;">
                    Punya pertanyaan seputar diet, kalori, atau menu sehat? <br>
                    Ahli gizi kami, <strong>Dr. Rina Anggraini</strong>, siap membantu Anda secara langsung.
                </p>

                <div class="d-flex flex-column flex-md-row gap-3 justify-content-center align-items-center">
                    <button onclick="openTawkChat()" class="btn-consult-trigger">
                        <i class="ti ti-message-circle me-2"></i> Chat Sekarang
                    </button>
                    
                    <a href="{{ route('user.menu') }}" class="btn btn-outline-secondary rounded-pill px-4 py-2 fw-bold" style="font-size: 16px;">
                        Lihat Menu Dulu
                    </a>
                </div>
                
                <p class="mt-4 text-muted small mb-0">
                    <i class="ti ti-info-circle"></i> Widget chat juga tersedia di pojok kanan bawah.
                </p>
            </div>

        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
    // Fungsi untuk membuka widget Tawk.to secara otomatis saat tombol diklik
    function openTawkChat() {
        if (typeof Tawk_API !== 'undefined') {
            Tawk_API.maximize(); // Membuka jendela chat
        } else {
            alert('Widget chat sedang memuat, mohon tunggu sebentar...');
        }
    }
</script>
<script type="text/javascript">
    var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
    (function(){
    var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
    s1.async=true;
    s1.src='https://embed.tawk.to/6943b8cd63447e19862c2838/1jco8jpf8';
    s1.charset='UTF-8';
    s1.setAttribute('crossorigin','*');
    s0.parentNode.insertBefore(s1,s0);
    })();
</script>
@endsection