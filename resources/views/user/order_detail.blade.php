@extends('user.layouts.app')

@section('content')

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
                    <br>
                    <span>Tanggal Pemesanan: {{ $pemesanan->created_at->format('d F Y') }}</span>
                </div>
                <div class="shipping-estimate">
                    {{-- Estimasi bisa dibuat dinamis jika ada data etd, untuk sekarang statis dulu atau +3 hari --}}
                    Estimasi Pengiriman: <strong>{{ $pemesanan->created_at->addDays(3)->format('d F Y') }}</strong>
                </div>
            </div>

            <hr class="section-divider">

            <div class="order-main-content">
                <div class="order-product-info">
                    @if($pemesanan->produk->galeri->isNotEmpty())
                        <img src="{{ asset('storage/' . $pemesanan->produk->galeri->first()->path_foto) }}" alt="{{ $pemesanan->produk->nama }}">
                    @else
                        <img src="{{ asset('images/placeholder.png') }}" alt="Placeholder">
                    @endif
                    <div class="product-text">
                        <h4>{{ $pemesanan->produk->nama }}</h4>
                        {{-- Deskripsi singkat produk --}}
                        <p class="text-muted">{{ Str::limit(strip_tags($pemesanan->produk->deskripsi), 50) }}</p>
                    </div>
                </div>
                <div class="order-price-info">
                    <span class="label">Harga Satuan:</span>
                    {{-- Kita hitung harga satuan murni (Total - Ongkir) / Qty --}}
                    @php
                        $hargaProdukTotal = $pemesanan->total_harga - $pemesanan->ongkos_kirim;
                        $hargaSatuan = $hargaProdukTotal / $pemesanan->jumlah_tiket;
                    @endphp
                    <span class="price">Rp {{ number_format($hargaSatuan, 0, ',', '.') }}</span>
                    <span class="quantity">Qty: {{ $pemesanan->jumlah_tiket }}</span>
                </div>
            </div>

            <hr class="section-divider">

            <div class="order-sub-details">
                <div class="detail-column">
                    <h5>Pembayaran</h5>
                    <p class="mb-1"><strong>Metode:</strong> {{ $pemesanan->pembayaran->metode_pembayaran ?? 'Midtrans' }}</p>
                    <p class="mb-0"><strong>Status:</strong> 
                        <span class="badge {{ $pemesanan->pembayaran->status_pembayaran == 'Lunas' ? 'bg-success' : 'bg-warning' }}">
                            {{ $pemesanan->pembayaran->status_pembayaran }}
                        </span>
                    </p>
                </div>
                
                {{-- PERBAIKAN: Menampilkan Jenis Kurir --}}
                <div class="detail-column">
                    <h5>Pengiriman</h5>
                    <p class="mb-1">
                        <strong>Kurir:</strong> {{ strtoupper($pemesanan->kurir ?? '-') }} 
                        {{-- Jika ada data service, bisa ditambah: ({{ $pemesanan->layanan_kurir }}) --}}
                    </p>
                    <p class="mb-0"><strong>Alamat:</strong></p>
                    <p class="text-muted">{{ $pemesanan->alamat_pengiriman ?? $pemesanan->pelanggan->alamat }}</p>
                </div>
            </div>

            <hr class="section-divider">

            {{-- PERBAIKAN: Order Summary yang Dinamis --}}
            <div class="order-summary-final">
                <h5>Rincian Biaya</h5>
                
                {{-- 1. Harga Produk (Subtotal) --}}
                <div class="summary-item">
                    <span>Subtotal Produk ({{ $pemesanan->jumlah_tiket }} item)</span>
                    <span>Rp {{ number_format($pemesanan->total_harga - $pemesanan->ongkos_kirim, 0, ',', '.') }}</span>
                </div>

                {{-- 2. Ongkos Kirim (Sesuai Database) --}}
                <div class="summary-item">
                    <span>Ongkos Kirim ({{ strtoupper($pemesanan->kurir ?? '') }})</span>
                    <span>Rp {{ number_format($pemesanan->ongkos_kirim, 0, ',', '.') }}</span>
                </div>

                <div class="summary-item">
                    <span>Pajak & Biaya Layanan</span>
                    <span>Rp 0</span> {{-- Ubah jika ada logic pajak --}}
                </div>

                <hr style="margin: 10px 0; opacity: 0.1;">

                {{-- 3. Total Akhir --}}
                <div class="summary-item total">
                    <span>Total Pembayaran</span>
                    <span style="color: #3B8C6E;">Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</span>
                </div>
            </div>
            
            {{-- Tombol Kembali atau Bayar (Opsional) --}}
            @if($pemesanan->pembayaran->status_pembayaran == 'Belum Lunas')
                <div class="mt-4">
                    <a href="{{ route('user.checkout.confirmation', $pemesanan) }}" class="btn btn-primary w-100" style="background-color: #3B8C6E; border: none; padding: 12px;">
                        Lanjutkan Pembayaran
                    </a>
                </div>
            @endif

        </div>
    </div>
</div>
@endsection