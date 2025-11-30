@extends('user.layouts.app')

@section('content')
    
{{-- Hero Section --}}
<div class="hero-section" style="background: rgb(153, 190, 143, 0.7);">
    <h1>"Healthy Meals, Your Way"</h1>
    <p>Personalized healthy catering for your lifestyle</p>
    <a href="{{ route('user.menu') }}" class="hero-button">Lihat Menu</a>
    
</div>

{{-- Semua konten di bawah ini akan memiliki latar belakang putih --}}
<div class="hero-section">

    {{-- Ringkasan Section "Services" --}}
    <section class="content-section text-center bg-light">
        <div class="container">
            <h2 class="section-title">Layanan Kami</h2>
            <p class="section-subtitle">Disesuaikan untuk setiap kebutuhan gaya hidup sehat Anda.</p>
                <div class="services-grid">
                    <a href="{{ route('user.menu', ['kategori' => 12]) }}" class="service-card">
                        <i class="ti ti-heartbeat"></i>
                        <h3>Healthy Diet</h3>
                        <p style="color: rgb(78, 74, 74)">Program diet terkurasi untuk mencapai berat badan ideal Anda.</p>
                    </a>

                    <a href="{{ route('user.menu', ['kategori' => 13]) }}" class="service-card">
                        <i class="ti ti-plus"></i>
                        <h3>Medical</h3>
                        <p style="color: rgb(78, 74, 74)">Menu khusus untuk mendukung kondisi kesehatan tertentu.</p>
                    </a>

                    <a href="{{ route('user.customize') }}" class="service-card">
                        <i class="ti ti-user-plus"></i>
                        <h3>Personal Customize</h3>
                        <p style="color: rgb(78, 74, 74)">Rancang sendiri menu harian Anda sesuai selera dan kebutuhan kalori.</p>
                    </a>
                </div>
                    <a href="{{ route('user.services') }}" class="cta-link">Lihat Semua Layanan</a>
        </div>
    </section>

    {{-- Ringkasan Section "Menu" --}}
    <section class="content-section bg-light">
        <div class="container">
            <h2 class="section-title text-center">Menu Populer</h2>
            <div class="product-grid">
                @foreach($produks as $produk)
                    <a href="{{ route('user.product.detail', $produk) }}" class="product-card">
                        <div class="product-image">
                            @if($produk->galeri->isNotEmpty())
                                <img src="{{ asset('storage/' . $produk->galeri->first()->path_foto) }}" alt="{{ $produk->nama }}">
                            @else
                                <img src="{{ asset('images/placeholder.png') }}" alt="No image">
                            @endif
                        </div>
                        <div class="product-info">
                            <h3>{{ $produk->nama }}</h3>
                        </div>
                    </a>
                @endforeach
            </div>
            <div class="text-center mt-4">
                <a href="{{ route('user.menu') }}" class="cta-link">Lihat Semua Menu</a>
            </div>
        </div>
    </section>

    {{-- Ringkasan Section "Blog" --}}
    <section class="content-section bg-light">
        <div class="container">
            <h2 class="section-title text-center">Dari Blog Kami</h2>
            <div class="blog-summary-grid">
                @foreach($artikels as $artikel)
                    <div class="post-card">
                        <div class="post-image">
                            <a href="{{ route('blog.show', $artikel) }}">
                                <img src="{{ asset('storage/' . $artikel->gambar) }}" alt="{{ $artikel->judul }}">
                            </a>
                            <div class="post-date">{{ $artikel->created_at ? $artikel->created_at->format('d F Y') : 'Tanggal tidak tersedia' }}</div>
                        </div>
                        <div class="post-content">
                            <h3><a href="{{ route('blog.show', $artikel) }}">{{ $artikel->judul }}</a></h3>
                            <p>{{ \Illuminate\Support\Str::limit(strip_tags($artikel->isi), 100) }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="text-center mt-4">
                <a href="{{ route('blog.index') }}" class="cta-link">Baca Artikel Lainnya</a>
            </div>
        </div>
    </section>

</div>
@endsection