@extends('user.layouts.app')

@push('styles')
{{-- CSS untuk Lightbox --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightgallery/2.7.2/css/lightgallery.min.css" />
@endpush

@section('content')

{{-- Bagian Hero --}}
<section class="about-hero" style="background-image: url('{{ asset('user/images/about-hero-bg.jpg') }}');">
    <div class="container">
        <h1 style="color: #fff;">Gallery</h1>
        <p class="text-white">Lihat momen dan hidangan terbaik dari SehatSaji.</p>
    </div>
</section>

{{-- Bagian Konten Galeri --}}
<div class="page-content">
    <section class="gallery-section">
        <div class="container">
            {{-- Container untuk Lightbox --}}
            <div class="gallery-grid" id="lightgallery">

                @forelse ($galeri as $item)
                    {{-- Setiap item adalah link untuk membuka gambar besar --}}
                    <a href="{{ asset('storage/' . $item->path_foto) }}" class="gallery-item" data-sub-html="<h4>{{ $item->produk->nama ?? 'Menu SehatSaji' }}</h4>">
                        <img src="{{ asset('storage/' . $item->path_foto) }}" alt="Foto {{ $item->produk->nama ?? '' }}">
                        <div class="gallery-overlay">
                            <i class="ti ti-search"></i>
                        </div>
                    </a>
                @empty
                    <p class="text-center">Belum ada gambar di galeri.</p>
                @endforelse

            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
{{-- JavaScript untuk Lightbox --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightgallery/2.7.2/lightgallery.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Inisialisasi LightGallery
        lightGallery(document.getElementById('lightgallery'), {
            selector: '.gallery-item',
            download: false // Sembunyikan tombol download
        });
    });
</script>
@endpush