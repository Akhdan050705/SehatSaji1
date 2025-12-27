@extends('user.layouts.app')

@push('styles')
    {{-- CSS tambahan untuk halaman ini --}}
    <style>
        .payment-details-card { text-align: center; }
        .payment-logo { height: 40px; margin-bottom: 20px; }
        .status-badge.pending { background-color: #ffc107; color: #333; }
        .cta-button-pay {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 8px;
            background-color: #3B8C6E;
            color: white;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .cta-button-pay:hover { background-color: #317259; }
    </style>
@endpush

@section('content')
<div class="page-content">
    <section class="content-section">
        <div class="container">
            <div class="section-header">
                <h2>Konfirmasi Pembayaran</h2>
            </div>
            
            <div class="confirmation-layout">
                {{-- Kolom Kiri: Detail Pesanan (opsional, bisa diringkas) --}}
                <div class="order-summary-card">
                    @if($pemesanan->produk->galeri->isNotEmpty())
                        <img src="{{ asset('storage/' . $pemesanan->produk->galeri->first()->path_foto) }}" class="summary-image">
                    @else
                        <img src="{{ asset('images/placeholder.png') }}" class="summary-image">
                    @endif
                    <div class="summary-details">
                        <h4>{{ $pemesanan->produk->nama }}</h4>
                        <p>Jumlah: {{ $pemesanan->jumlah_tiket }}</p>
                    </div>
                </div>

                {{-- Kolom Kanan: Detail Pembayaran --}}
                <div class="payment-details-card">
                    <img src="{{ asset('user/images/payments/midtrans.png') }}" alt="Midtrans" class="payment-logo">
                    
                    <div class="detail-item">
                        <span>Metode Pembayaran:</span>
                        <strong>{{ $pemesanan->pembayaran->metode_pembayaran }} (via Midtrans)</strong>
                    </div>
                    <hr>
                    <div class="detail-item">
                        <span>Total Pembelian:</span>
                        <strong style="font-size: 24px;">Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</strong>
                    </div>
                    <hr>
                    <div class="detail-item">
                        <span>Status Pembayaran:</span>
                        <span class="status-badge pending">{{ $pemesanan->pembayaran->status_pembayaran }}</span>
                    </div>

                    {{-- Tombol Pembayaran --}}
                    <button class="cta-button-pay mt-4" id="pay-button">Lakukan Pembayaran</button>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@push('scripts')
{{-- 1. Load Pustaka Midtrans Snap --}}
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>

{{-- 2. Script untuk Memanggil Snap --}}
<script type="text/javascript">
    document.getElementById('pay-button').onclick = function(){
        // Ambil snapToken dari controller
        const snapToken = "{{ $snapToken }}";

        // Panggil snap.pay()
        snap.pay(snapToken, {
            // JIKA SUKSES BAYAR
            onSuccess: function(result){
                console.log("Sukses bayar!", result);
                // 👇 INI KUNCINYA: Redirect ke Controller untuk update status Database 👇
                window.location.href = "{{ route('user.payment.finish') }}?order_id=" + result.order_id;
            },
            
            // JIKA PENDING (Belum selesai bayar tapi ditutup/keluar)
            onPending: function(result){
                console.log("Pending!", result);
                // Tetap arahkan ke finish untuk cek status (siapa tahu user transfer tapi browser close)
                window.location.href = "{{ route('user.payment.finish') }}?order_id=" + result.order_id;
            },
            
            // JIKA ERROR
            onError: function(result){
                console.log("Error!", result);
                alert('Pembayaran gagal. Silakan coba lagi.');
            },
            
            // JIKA DITUTUP TANPA BAYAR
            onClose: function(){
                alert('Anda menutup pop-up pembayaran sebelum selesai.');
            }
        });
    };
</script>
@endpush