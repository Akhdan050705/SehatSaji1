@extends('utama')

@section('content')
<div class="card">
    <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">Detail Produk: {{ $produk->nama }}</h5>

        <div class="mb-3">
            <img src="{{ asset('uploads/' . $produk->foto) }}" alt="Foto Produk" class="img-fluid rounded" style="max-width: 300px;">
        </div>
        <p><strong>Kategori:</strong> {{ $produk->kategori->nama_kategori ?? 'N/A' }}</p>
        <p><strong>Lokasi:</strong> {{ $produk->lokasi }}</p>
        <p><strong>Harga:</strong> Rp {{ number_format($produk->harga) }}</p>
        <hr>
        <p><strong>Deskripsi:</strong></p>
        <p>{{ $produk->deskripsi }}</p>

        <a href="{{ route('produk.index') }}" class="btn btn-primary">Kembali</a>
    </div>
</div>
@endsection