@extends('user.layouts.app')

@section('content')

{{-- Bagian Hero --}}
<section class="about-hero" style="background-image: url('{{ asset('storage/' . $artikel->gambar) }}');">
    {{-- Kita tidak perlu judul di sini karena judulnya akan ada di konten --}}
</section>

{{-- Bagian Konten Blog --}}
<div class="page-content">
    <section class="content-section">
        <div class="container">
            <div class="blog-layout">

                {{-- Kolom Kiri: Isi Postingan --}}
                <div class="post-full-content">
                    <a href="#" class="post-category">{{ $artikel->kategori->nama_kategori ?? 'Tanpa Kategori' }}</a>
                    <h1>{{ $artikel->judul }}</h1>
                    <div class="post-meta">
                        <span><i class="ti ti-calendar"></i> {{ $artikel->created_at->format('d F Y') }}</span>
                    </div>
                    <div class="post-body">
                        {!! $artikel->isi !!} {{-- Menggunakan {!! !!} agar format HTML di dalam teks bisa tampil --}}
                    </div>
                </div>

                {{-- Kolom Kanan: Sidebar --}}
                @include('user.blog.partials.sidebar')

            </div>
        </div>
    </section>
</div>

@endsection