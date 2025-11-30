@extends('user.layouts.app')

@section('content')
<section class="product-detail-section">
    <div class="container">
        {{-- Menambahkan data-price untuk dibaca oleh JavaScript --}}
        <div class="product-detail-layout" data-base-price="{{ $produk->harga }}">
            
            {{-- KOLOM KIRI: GALERI GAMBAR --}}
            <div class="product-gallery">
                @if($produk->galeri->isNotEmpty())
                    <div class="thumbnail-list">
                        @foreach($produk->galeri as $foto)
                            <img src="{{ asset('storage/' . $foto->path_foto) }}" alt="thumbnail">
                        @endforeach
                    </div>
                    <div class="main-image">
                        <img src="{{ asset('storage/' . $produk->galeri->first()->path_foto) }}" alt="{{ $produk->nama }}">
                        <div class="nutrition-info">
                            <strong>{{ $produk->nama }}</strong>
                            <ul>
                                <li>Protein: ± 80 gram</li>
                                <li>Kalori: ± 280 kkal</li>
                                <li>Lemak: ± 9 gram</li>
                            </ul>
                        </div>
                    </div>
                @else
                    <div class="main-image placeholder-image">
                        <img src="{{ asset('images/placeholder.png') }}" alt="No image available">
                    </div>
                @endif
            </div>

            {{-- KOLOM KANAN: DETAIL & OPSI --}}
            <div class="product-details">
                <h1>{{ $produk->kategori->tipe_pembelian == 'paket' ? $produk->nama : $produk->kategori->nama_kategori }}</h1>
                <p>{{ $produk->deskripsi }}</p>

                {{-- ====================================================== --}}
                {{-- ============ LOGIKA KONDISIONAL DIMULAI ============== --}}
                {{-- ====================================================== --}}
                
                @if ($produk->kategori->tipe_pembelian == 'harian')
                    
                    {{-- OPSI UNTUK KATEGORI TIPE 'HARIAN' --}}
                    <div class="package-options">
                        <h3>Durasi Paket</h3>
                        <div class="duration-buttons">
                            <button class="duration-btn active" data-days="7">7 Hari</button>
                            <button class="duration-btn" data-days="14">14 Hari</button>
                            <button class="duration-btn" data-days="30">30 Hari</button>
                        </div>
                    </div>
                    <div class="package-choices">
                        <h3>Pilihan Paket</h3>
                        <div class="choice-cards">
                            <div class="choice-card active" data-multiplier="1">
                                <i class="ti ti-sun"></i>
                                <span>Makan Siang</span>
                                <strong>Rp {{ number_format($produk->harga, 0, ',', '.') }}</strong>
                            </div>
                            <div class="choice-card" data-multiplier="2">
                                <i class="ti ti-moon"></i>
                                <span>Makan Siang & Malam</span>
                                <strong>Rp {{ number_format($produk->harga * 2, 0, ',', '.') }}</strong>
                            </div>
                        </div>
                    </div>

                @else

                    <div class="package-options">
                        <h3>Jumlah Pax</h3>
                        <div class="pax-input">
                            <input type="number" id="pax-input" value="1" min="1" class="form-control">
                        </div>
                    </div>

                @endif
                
                <hr>
                <div class="total-price-section">
                    <span>Total Harga:</span>
                    <h2 id="total-price-display">Rp {{ number_format($produk->harga, 0, ',', '.') }}</h2>
                </div>
                
                <form action="{{ route('user.pemesanan.create', $produk) }}" method="POST">
                    @csrf
                    {{-- Input untuk Jumlah Porsi --}}
                    <div class="package-options mt-4">
                        <h3>Jumlah Porsi</h3>
                        <div class="pax-input">
                            <input type="number" id="quantity" name="quantity" value="1" min="1" class="form-control">
                        </div>
                    </div>

                    {{-- Tampilan Total Harga Dinamis --}}
                    <hr>
                    
                    {{-- Input tersembunyi untuk mengirim total harga ke controller --}}
                    <input type="hidden" name="total_harga" id="total_harga" value="{{ $produk->harga }}">

                    <button type="submit" class="add-to-cart-btn">Pesan Sekarang</button>
                </form>
            </div>

        </div>
    </div>
</section>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Ambil elemen penting dari HTML
    const layout = document.querySelector('.product-detail-layout');
    if (!layout) return; // Hentikan script jika tidak di halaman detail yang benar

    const basePrice = parseFloat(layout.dataset.basePrice);
    const priceDisplay = document.getElementById('total-price-display');
    const hiddenTotalInput = document.getElementById('total_harga'); // Untuk form
    const hiddenQuantityInput = document.getElementById('quantity'); // Untuk form

    // Formatter untuk format Rupiah
    const formatter = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    });

    // Variabel untuk menyimpan pilihan
    let duration = 7;
    let multiplier = 1;
    let pax = 1;
    
    const purchaseType = "{{ $produk->kategori->tipe_pembelian }}";

    // Fungsi utama untuk menghitung dan menampilkan total harga
    function calculateTotal() {
        let totalPrice = 0;
        let finalQuantity = 1;

        if (purchaseType === 'harian') {
            totalPrice = basePrice * multiplier * duration;
            finalQuantity = multiplier * duration; // Total porsi
        } else { // Tipe 'paket'
            totalPrice = basePrice * pax;
            finalQuantity = pax;
        }
        
        priceDisplay.innerText = formatter.format(totalPrice);
        
        // Update input tersembunyi yang akan dikirim ke controller
        if(hiddenTotalInput) hiddenTotalInput.value = totalPrice;
        if(hiddenQuantityInput) hiddenQuantityInput.value = finalQuantity;
    }

    // --- Event Listeners (Hanya dijalankan jika elemennya ada) ---

    // Untuk Tipe 'harian'
    const durationBtns = document.querySelectorAll('.duration-btn');
    const choiceCards = document.querySelectorAll('.choice-card');

    if (durationBtns.length > 0) {
        durationBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                durationBtns.forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
                duration = parseInt(btn.dataset.days);
                calculateTotal();
            });
        });
    }

    if (choiceCards.length > 0) {
        choiceCards.forEach(card => {
            card.addEventListener('click', () => {
                choiceCards.forEach(c => c.classList.remove('active'));
                card.classList.add('active');
                multiplier = parseInt(card.dataset.multiplier);
                calculateTotal();
            });
        });
    }

    // Untuk Tipe 'paket'
    const paxInput = document.getElementById('pax-input');
    if (paxInput) {
        paxInput.addEventListener('input', () => {
            pax = parseInt(paxInput.value) || 1;
            if (pax < 1) pax = 1; // Pastikan jumlah tidak kurang dari 1
            paxInput.value = pax;
            calculateTotal();
        });
    }

    // Hitung total awal saat halaman pertama kali dimuat
    calculateTotal();
});
</script>
@endsection