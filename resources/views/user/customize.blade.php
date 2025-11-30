@extends('user.layouts.app')

@section('content')
<div class="page-content">
    <section class="content-section">
        {{-- BUNGKUS SEMUA DENGAN TAG FORM --}}
        <form id="customize-form" action="{{ route('user.pemesanan.create.customize') }}" method="POST">
            @csrf
            <div class="container">
                <div class="section-header">
                    <h2>Choose What You Need & Customize</h2>
                </div>

                @foreach($produksDikelompokkan as $namaTipe => $produks)
                    <h3 class="menu-group-title">Menu {{ $namaTipe }}:</h3>
                    <div class="customize-grid">
                        @foreach($produks as $produk)
                            <div class="customize-card" data-price="{{ $produk->harga }}" data-id="{{ $produk->id_produk }}" data-name="{{ $produk->nama }}">
                                {{-- ... (Gambar dan Info Produk) ... --}}
                                @if($produk->galeri->isNotEmpty())
                                    <img src="{{ asset('storage/' . $produk->galeri->first()->path_foto) }}" alt="{{ $produk->nama }}">
                                @else
                                    <img src="{{ asset('images/placeholder.png') }}" alt="Placeholder">
                                @endif
                                <div class="card-info">
                                    <p class="name">{{ $produk->nama }}</p>
                                    <p class="price">Rp {{ number_format($produk->harga, 0, ',', '.') }}</p>
                                </div>
                                <div class="quantity-selector">
                                    <button type="button" class="btn-qty minus">-</button>
                                    <input type="number" class="qty-input" value="0" readonly name="items[{{ $produk->id_produk }}]">
                                    <button type="button" class="btn-qty plus">+</button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </form>
    </section>
</div>

{{-- Ubah Floating Footer agar bisa submit form --}}
<div class="floating-footer">
    <div class="container">
        <div class="total-display">
            <span>Rp</span>
            <span id="total-price">0</span>
        </div>
        {{-- Tombol checkout sekarang adalah tombol submit --}}
        <button type="submit" form="customize-form" class="btn-checkout">CHECKOUT</button>
    </div>
</div>
@endsection

@section('scripts')
{{-- JavaScript Anda dari sebelumnya tidak perlu diubah, cukup salin kembali --}}
<script>
document.addEventListener('DOMContentLoaded', function () {
    const cards = document.querySelectorAll('.customize-card');
    const totalPriceElement = document.getElementById('total-price');

    function calculateTotal() {
        let total = 0;
        cards.forEach(card => {
            const price = parseFloat(card.dataset.price);
            const quantity = parseInt(card.querySelector('.qty-input').value);
            total += price * quantity;
        });
        totalPriceElement.innerText = new Intl.NumberFormat('id-ID').format(total);
    }

    cards.forEach(card => {
        const minusBtn = card.querySelector('.minus');
        const plusBtn = card.querySelector('.plus');
        const qtyInput = card.querySelector('.qty-input');

        minusBtn.addEventListener('click', function () {
            let qty = parseInt(qtyInput.value);
            if (qty > 0) {
                qtyInput.value = qty - 1;
                calculateTotal();
            }
        });

        plusBtn.addEventListener('click', function () {
            let qty = parseInt(qtyInput.value);
            qtyInput.value = qty + 1;
            calculateTotal();
        });
    });
});
</script>
@endsection