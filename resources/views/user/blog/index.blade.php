@extends('user.layouts.app')

@section('content')

{{-- Bagian Hero --}}
<section class="about-hero" style="background-image: url('{{ asset('user/images/about-hero-bg.jpg') }}');">
    <div class="container">
        <h1 style="color: #fff;">Blog</h1>
    </div>
</section>

{{-- Bagian Konten Blog --}}
<div class="page-content">
    <section class="content-section">
        <div class="container">
            <div class="blog-layout">

                {{-- Kolom Kiri: Daftar Postingan --}}
                <div class="blog-posts">
                    @forelse($artikels as $artikel)
                        <div class="post-card">
                            <div class="post-image">
                                <a href="#">
                                    <img src="{{ asset('storage/' . $artikel->gambar) }}" alt="{{ $artikel->judul }}">
                                </a>
                                <div class="post-date">{{ $artikel->created_at ? $artikel->created_at->format('d F Y') : 'Tanggal tidak tersedia' }}</div>
                            </div>
                            <div class="post-content">
                                <h2><a href="{{ route('blog.show', $artikel) }}">{{ $artikel->judul }}</a></h2>
                                <p>{{ \Illuminate\Support\Str::limit(strip_tags($artikel->isi), 200) }}</p>
                                <div class="post-meta">
                                    <span><i class="ti ti-user"></i>{{ $artikel->kategori?->nama_kategori ?? 'Tanpa Kategori' }}</span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p>Belum ada artikel yang dipublikasikan.</p>
                    @endforelse

                    {{-- Link Pagination --}}
                    <div class="pagination-links">
                        {{ $artikels->links() }}
                    </div>
                </div>

                {{-- Kolom Kanan: Sidebar --}}
                @include('user.blog.partials.sidebar')

            </div>
        </div>
    </section>
</div>

@endsection