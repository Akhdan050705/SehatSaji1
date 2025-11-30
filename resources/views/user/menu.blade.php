@extends('user.layouts.app')

@section('content')

{{-- Bagian Hero --}}
<section class="about-hero" style="background-image: url('{{ asset('user/images/menu-hero-bg.jpg') }}');">
    <div class="container">
        <h1>Choose What You Need<br>& Customize</h1>
    </div>
</section>

{{-- Bagian Konten Menu --}}
<div class="page-content">
    <section class="content-section">
        <div class="container">

            {{-- Filter Bar --}}
            <div class="filter-bar">
                <span>Filter:</span>
                <form action="{{ route('user.menu') }}" method="GET" id="filter-form">
                    <select name="kategori" class="filter-select" onchange="document.getElementById('filter-form').submit();">
                        <option value="">Semua Menu</option>
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id_kategori }}" @if(request('kategori') == $kategori->id_kategori) selected @endif>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>

            {{-- Product Grid --}}
            <div class="product-grid">
                @forelse($produks as $produk)
                    <a href="{{ route('user.product.detail', $produk) }}" class="product-card">
                        <div class="product-image">
                            {{-- Cek apakah produk ini punya foto di galeri --}}
                            @if($produk->galeri->isNotEmpty())
                                {{-- Jika ada, tampilkan foto yang pertama --}}
                                <img src="{{ asset('storage/' . $produk->galeri->first()->path_foto) }}" alt="{{ $produk->nama }}">
                            @else
                                {{-- Jika tidak ada foto, tampilkan gambar placeholder --}}
                                <img src="{{ asset('images/placeholder.png') }}" alt="No image available">
                            @endif
                        </div>
                        <div class="product-info">
                            <h3>{{ $produk->nama }}</h3>
                        </div>
                    </a>
                @empty
                    <p>Produk tidak ditemukan.</p>
                @endforelse
            </div>

        </div>
    </section>
</div>
@endsection