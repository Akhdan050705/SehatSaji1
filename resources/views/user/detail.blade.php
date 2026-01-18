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
                        
                        {{-- UPDATE: INFORMASI GIZI DINAMIS --}}
                        <div class="nutrition-info">
                            <strong>{{ $produk->nama }}</strong>
                            <ul>
                                {{-- Hanya tampilkan jika datanya ada di database --}}
                                @if($produk->protein)
                                    <li><i class="ti ti-meat"></i> Protein: {{ $produk->protein }}</li>
                                @endif
                                
                                @if($produk->kalori)
                                    <li><i class="ti ti-flame"></i> Kalori: {{ $produk->kalori }}</li>
                                @endif
                                
                                @if($produk->lemak)
                                    <li><i class="ti ti-droplet"></i> Lemak: {{ $produk->lemak }}</li>
                                @endif

                                {{-- Jika semua data kosong, tampilkan default (opsional) --}}
                                @if(!$produk->protein && !$produk->kalori && !$produk->lemak)
                                    <li><i>Data gizi belum tersedia</i></li>
                                @endif
                            </ul>
                        </div>
                        {{-- END UPDATE --}}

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
                    
                    {{-- OPSI UNTUK KATEGORI TIPE 'HARIAN' (Catering) --}}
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

                    {{-- OPSI UNTUK KATEGORI TIPE 'PAKET' (Satuan/Wisata) --}}
                    <div class="package-options">
                        <h3>Jumlah Pax / Porsi</h3>
                        <div class="pax-input">
                            <input type="number" id="pax-input" value="1" min="1" class="form-control" style="width: 100px;">
                        </div>
                    </div>

                @endif
                
                <hr>
                
                {{-- Tampilan Total Harga --}}
                <div class="total-price-section">
                    <span>Total Harga:</span>
                    <h2 id="total-price-display">Rp {{ number_format($produk->harga, 0, ',', '.') }}</h2>
                </div>
                
                {{-- FORM PEMESANAN --}}
                <form action="{{ route('user.pemesanan.create', $produk) }}" method="POST">
                    @csrf
                    
                    {{-- INPUT HIDDEN: Diisi otomatis oleh JavaScript --}}
                    {{-- quantity: Menyimpan jumlah tiket/porsi akhir --}}
                    <input type="hidden" name="quantity" id="hidden_quantity" value="1">
                    
                    {{-- total_harga: Menyimpan total rupiah akhir --}}
                    <input type="hidden" name="total_harga" id="hidden_total_harga" value="{{ $produk->harga }}">

                    <button type="submit" class="add-to-cart-btn mt-3">Pesan Sekarang</button>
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
    if (!layout) return;

    const basePrice = parseFloat(layout.dataset.basePrice);
    const priceDisplay = document.getElementById('total-price-display');
    
    // Input hidden untuk form
    const hiddenTotalInput = document.getElementById('hidden_total_harga'); 
    const hiddenQuantityInput = document.getElementById('hidden_quantity'); 

    // Formatter Rupiah
    const formatter = new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0
    });

    // Variabel Default
    let duration = 7;
    let multiplier = 1; // 1 = Siang, 2 = Siang+Malam
    let pax = 1;
    
    // Cek tipe pembelian dari PHP
    const purchaseType = "{{ $produk->kategori->tipe_pembelian }}";

    // Fungsi Hitung Total
    function calculateTotal() {
        let totalPrice = 0;
        let finalQuantity = 1;

        if (purchaseType === 'harian') {
            // Rumus Catering: Harga Dasar x (Siang/Malam) x Durasi Hari
            totalPrice = basePrice * multiplier * duration;
            
            // --- PERBAIKAN DI SINI ---
            // Quantity JANGAN 1. Tapi harus hasil perkalian (Multiplier x Durasi).
            // Agar saat dihitung ulang oleh Controller (Harga x Quantity), hasilnya cocok.
            finalQuantity = multiplier * duration; 

        } else { 
            // Rumus Paket/Wisata: Harga Satuan x Jumlah Orang
            totalPrice = basePrice * pax;
            finalQuantity = pax;
        }
        
        // Update Tampilan UI
        priceDisplay.innerText = formatter.format(totalPrice);
        
        // Update Input Hidden (agar terkirim ke Controller)
        if(hiddenTotalInput) hiddenTotalInput.value = totalPrice;
        if(hiddenQuantityInput) hiddenQuantityInput.value = finalQuantity;
    }

    // --- Event Listeners ---

    // 1. Logika tombol Durasi (7 Hari, 14 Hari, dst)
    const durationBtns = document.querySelectorAll('.duration-btn');
    if (durationBtns.length > 0) {
        durationBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                // Hapus kelas active dari semua tombol
                durationBtns.forEach(b => b.classList.remove('active'));
                // Tambah kelas active ke tombol yg diklik
                btn.classList.add('active');
                
                duration = parseInt(btn.dataset.days);
                calculateTotal();
            });
        });
    }

    // 2. Logika Pilihan Paket (Makan Siang / Siang & Malam)
    const choiceCards = document.querySelectorAll('.choice-card');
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

    // 3. Logika Input Pax (Manual Number)
    const paxInput = document.getElementById('pax-input');
    if (paxInput) {
        paxInput.addEventListener('input', () => {
            let val = parseInt(paxInput.value);
            // Validasi tidak boleh < 1
            if (isNaN(val) || val < 1) {
                pax = 1;
            } else {
                pax = val;
            }
            calculateTotal();
        });
    }

    // Hitung total awal saat halaman load
    calculateTotal();
});
</script>
@endsection