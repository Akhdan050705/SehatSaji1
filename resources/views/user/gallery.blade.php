@extends('user.layouts.app')

@push('styles')
{{-- CSS untuk Lightbox & Plugin Zoom --}}
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightgallery/2.7.2/css/lightgallery.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightgallery/2.7.2/css/lg-zoom.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightgallery/2.7.2/css/lg-thumbnail.min.css" />
@endpush

@section('content')

{{-- Bagian Hero (Konsisten dengan Page Lain) --}}
<section class="about-hero" style="background-image: url('{{ asset('user/images/about-hero-bg.jpg') }}');">
    <div class="hero-overlay"></div> {{-- Overlay gelap agar teks terbaca --}}
    <div class="container position-relative z-index-1">
        <h1 class="text-white fw-bold display-4">Gallery Kami</h1>
        <p class="text-white-50 fs-5">Intip lezatnya menu sehat yang kami sajikan dengan penuh cinta.</p>
    </div>
</section>

{{-- Bagian Konten Galeri --}}
<div class="page-content bg-light">
    <section class="gallery-section">
        <div class="container">
            
            {{-- Filter Kategori (Opsional - Pemanis tampilan) --}}
            <div class="text-center mb-5">
                <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill fs-6">#HealthyLife</span>
                <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill fs-6 ms-2">#FoodPhotography</span>
            </div>

            {{-- Container Masonry --}}
            <div class="gallery-masonry" id="lightgallery">
                @forelse ($galeri as $item)
                    <a href="{{ asset('storage/' . $item->path_foto) }}" 
                       class="gallery-card" 
                       data-sub-html="<h4 class='text-white'>{{ $item->produk->nama ?? 'Menu SehatSaji' }}</h4><p>{{ $item->produk->deskripsi ?? 'Pilihan sehat untuk Anda' }}</p>">
                        
                        <div class="gallery-img-wrapper">
                            <img src="{{ asset('storage/' . $item->path_foto) }}" alt="{{ $item->produk->nama ?? '' }}" loading="lazy">
                        </div>
                        
                        <div class="gallery-overlay">
                            <div class="overlay-content">
                                <i class="ti ti-zoom-in fs-2 mb-2"></i>
                                <h5>{{ $item->produk->nama ?? 'Menu SehatSaji' }}</h5>
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="col-12 text-center py-5">
                        <div class="empty-state">
                            <i class="ti ti-photo-off fs-1 text-muted mb-3"></i>
                            <h4 class="text-muted">Galeri foto belum tersedia.</h4>
                        </div>
                    </div>
                @endforelse
            </div>

        </div>
    </section>
</div>
@endsection

@push('scripts')
{{-- JavaScript untuk Lightbox + Plugins --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightgallery/2.7.2/lightgallery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightgallery/2.7.2/plugins/zoom/lg-zoom.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightgallery/2.7.2/plugins/thumbnail/lg-thumbnail.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        lightGallery(document.getElementById('lightgallery'), {
            selector: '.gallery-card',
            plugins: [lgZoom, lgThumbnail], // Tambahkan fitur zoom
            speed: 500,
            download: false
        });
    });
</script>
@endpush