@extends('user.layouts.app')

@section('content')

{{-- Bagian Navigasi Status --}}
<div class="page-content bg-light">
    <div class="container">
        <div class="status-navbar">
            <a href="#" class="status-item {{ $pemesanan->status_pemesanan == 'Belum Bayar' ? 'active' : '' }}">Belum Bayar</a>
            <a href="#" class="status-item {{ $pemesanan->status_pemesanan == 'Sedang Diproses' ? 'active' : '' }}">Sedang Diproses</a>
            <a href="#" class="status-item {{ $pemesanan->status_pemesanan == 'Dikirim' ? 'active' : '' }}">Dikirim</a>
            <a href="#" class="status-item {{ $pemesanan->status_pemesanan == 'Selesai' ? 'active' : '' }}">Selesai</a>
            <a href="#" class="status-item {{ $pemesanan->status_pemesanan == 'Dibatalkan' ? 'active' : '' }}">Dibatalkan</a>
            <a href="#" class="status-item">Semua Pesanan</a>
        </div>
    </div>
</div>

{{-- Bagian Timeline Status --}}
<div class="page-content" style="padding-top: 40px;">
    <div class="container">
        <div class="timeline-container">
            {{-- Isi timeline status bisa ditambahkan di sini nanti --}}
        </div>

        {{-- Detail Pesanan Utama --}}
        <div class="order-detail-card">
            <div class="order-info-header">
                <div>
                    <strong>Order ID: {{ $pemesanan->kode_booking }}</strong>
                    <span>Tanggal Pemesanan: {{ $pemesanan->created_at->format('d F Y') }}</span>
                </div>
                <div class="shipping-estimate">
                    Estimasi Pengiriman: <strong>27 Oktober 2025</strong>
                </div>
            </div>

            <hr class="section-divider">

            <div class="order-main-content">
                <div class="order-product-info">
                    @if($pemesanan->produk->galeri->isNotEmpty())
                        <img src="{{ asset('storage/' . $pemesanan->produk->galeri->first()->path_foto) }}" alt="{{ $pemesanan->produk->nama }}">
                    @else
                        <img src="{{ asset('images/placeholder.jpg') }}" alt="Placeholder">
                    @endif
                    <div class="product-text">
                        <h4>{{ $pemesanan->produk->nama }}</h4>
                        <p>7 hari | Makan malam</p> {{-- Ini bisa didinamiskan nanti --}}
                    </div>
                </div>
                <div class="order-price-info">
                    <span class="label">Total Pesanan:</span>
                    <span class="price">Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</span>
                    <span class="quantity">Qty: {{ $pemesanan->jumlah_tiket }}</span>
                </div>
            </div>

            <hr class="section-divider">

            <div class="order-sub-details">
                <div class="detail-column">
                    <h5>Pembayaran</h5>
                    <p>{{ $pemesanan->pembayaran->metode_pembayaran ?? 'N/A' }}</p>
                    <p>1234****56</p>
                </div>
                <div class="detail-column">
                    <h5>Pengiriman</h5>
                    <p>Alamat:</p>
                    <p>{{ $pemesanan->alamat_pengiriman ?? $pemesanan->pelanggan->alamat }}</p>
                </div>
            </div>

            <hr class="section-divider">

            <div class="order-summary-final">
                <h5>Order Summary</h5>
                <div class="summary-item">
                    <span>Discount</span>
                    <span>-</span>
                </div>
                <div class="summary-item">
                    <span>Delivery</span>
                    <span>Gratis Ongkir</span>
                </div>
                <div class="summary-item">
                    <span>Tax</span>
                    <span>Free</span>
                </div>
                <div class="summary-item total">
                    <span>Total</span>
                    <span>Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>
</section>
</div>
@endsection