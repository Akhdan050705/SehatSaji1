@extends('user.layouts.app')

@section('content')
<div class="page-content bg-light">
    <section class="content-section">
        <div class="container">
            <div class="section-header" style="margin-bottom: 30px;">
                <h2>Riwayat Pesanan Saya</h2>
            </div>

            {{-- NAVIGASI STATUS BARU --}}
            <div class="status-navbar">
                @php 
                    // Sesuaikan nama status ini agar SAMA PERSIS dengan di database
                    $statuses = ['Semua Pesanan', 'Belum Lunas', 'Sedang Diproses', 'Dikirim', 'Selesai', 'Dibatalkan']; 
                @endphp
                
                @foreach($statuses as $status)
                    <a href="{{ route('user.orders.index', ['status' => $status]) }}" 
                       class="status-item {{ $currentStatus == $status ? 'active' : '' }}">
                       {{ $status }}
                    </a>
                @endforeach
            </div>

            <div class="order-list-container" style="margin-top: 30px;">
                {{-- Daftar pesanan Anda (kode @forelse) --}}
                @forelse($pesanans as $pesanan)
                    <div class="order-list-item">
                        <div class="order-item-info">
                            <div>
                                <span class="order-id">Order ID: {{ $pesanan->kode_booking }}</span>
                                <span class="order-date">{{ $pesanan->created_at->format('d F Y') }}</span>
                            </div>
                            <span class="status-badge" data-status="{{ $pesanan->status_pemesanan }}">{{ $pesanan->status_pemesanan }}</span>
                        </div>
                        <div class="order-item-details">
                            <div class="order-item-product">
                                @if($pesanan->produk && $pesanan->produk->galeri->isNotEmpty())
                                    <img src="{{ asset('storage/' . $pesanan->produk->galeri->first()->path_foto) }}" alt="Produk">
                                @else
                                    <img src="{{ asset('images/placeholder.png') }}" alt="Produk">
                                @endif
                                <span>{{ $pesanan->produk->nama ?? 'Produk Dihapus' }} (x{{ $pesanan->jumlah_tiket }})</span>
                            </div>
                            <div class="order-item-actions">
                                <p>Total: <strong>Rp {{ number_format($pesanan->total_harga, 0, ',', '.') }}</strong></p>
                                <a href="{{ route('user.order.detail', $pesanan->id) }}" class="cta-button-small">Lihat Detail</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center p-5 bg-white rounded shadow-sm">
                        <p>Anda belum memiliki pesanan dengan status ini.</p>
                        <a href="{{ route('user.menu') }}" class="cta-button">Mulai Belanja</a>
                    </div>
                @endforelse
            </div>
            
            <div class="mt-5 d-flex justify-content-center">
                {{ $pesanans->appends(request()->query())->links() }}
            </div>
        </div>
    </section>
</div>
@endsection