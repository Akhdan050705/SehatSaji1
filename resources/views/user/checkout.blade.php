@extends('user.layouts.app')

@push('styles')
<style>
    /* Style tambahan untuk pilihan pembayaran */
    .payment-option-label {
        display: block;
        border: 1px solid #ced4da;
        border-radius: 8px;
        padding: 15px;
        cursor: pointer;
        transition: all 0.3s;
    }
    .payment-option-label:hover {
        background-color: #f8f9fa;
        border-color: #3B8C6E;
    }
    /* Style saat radio button dipilih */
    input[type="radio"]:checked + .payment-option-label {
        border-color: #3B8C6E;
        background-color: #e8f5e9;
        box-shadow: 0 0 0 1px #3B8C6E;
    }
    .payment-option-input {
        display: none; /* Sembunyikan radio button asli */
    }
</style>
@endpush

@section('content')
<div class="page-content">
    <section class="content-section">
        <div class="container">
            <form action="{{ route('user.checkout.process', $pemesanan) }}" method="POST" id="checkout-form">
                @csrf
                <div class="checkout-layout">
                    {{-- Kolom Alamat & Pengiriman --}}
                    <div class="checkout-card">
                        <h3>Alamat Pengiriman</h3>
                        
                        {{-- Dropdown Provinsi --}}
                        <div class="mb-3">
                            <label for="province_id" class="form-label">Provinsi</label>
                            <select name="province_id" id="province_id" class="form-select" required>
                                <option value="">Pilih Provinsi</option>
                                @foreach($provinces as $province)
                                    <option value="{{ $province['id'] }}">{{ $province['name'] }}</option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Dropdown Kota --}}
                        <div class="mb-3">
                            <label for="city_id" class="form-label">Kota/Kabupaten</label>
                            <select name="city_id" id="city_id" class="form-select" required disabled>
                                <option value="">Pilih Kota/Kabupaten</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="alamat_pengiriman" class="form-label">Alamat Lengkap</label>
                            <textarea name="alamat_pengiriman" id="alamat_pengiriman" rows="3" class="form-control" placeholder="Nama Jalan, Nomor Rumah, RT/RW, Kelurahan, Kecamatan..." required>{{ old('alamat_pengiriman', auth('pelanggan')->user()->alamat) }}</textarea>
                        </div>

                        <div class="mb-3">
                             <label for="courier" class="form-label">Pilih Kurir</label>
                             <select name="courier" id="courier" class="form-select" required>
                                 <option value="">Pilih Kurir</option>
                                 <option value="jne">JNE</option>
                                 <option value="pos">POS Indonesia</option>
                                 <option value="tiki">TIKI</option>
                             </select>
                        </div>

                         <div id="shipping-options" class="mt-3">
                             {{-- Opsi ongkir (radio button) akan muncul di sini via AJAX --}}
                         </div>
                    </div>

                    {{-- Kolom Kanan: Ringkasan & Pembayaran --}}
                    <div class="checkout-card">
                        <h3>Ringkasan Pesanan</h3>
                        <div class="order-item">
                            <span>{{ $pemesanan->produk->nama }} (x{{ $pemesanan->jumlah_tiket }})</span>
                            <strong>Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</strong>
                        </div>
                        <hr>
                        <div class="order-item">
                            <span>Ongkos Kirim</span>
                            <strong id="shipping-cost-display">Rp 0</strong>
                        </div>
                        <hr>
                        <div class="order-item total">
                            <span>Total Pembayaran</span>
                            <strong id="total-payment-display">Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</strong>
                        </div>

                        {{-- BAGIAN INI YANG DIUPDATE UNTUK MIDTRANS --}}
                        <h3 class="mt-4">Metode Pembayaran</h3>
                        <div class="payment-section">
                            {{-- Opsi Midtrans --}}
                            <div class="mb-3">
                                <input type="radio" name="metode_pembayaran" id="payment_midtrans" value="Midtrans" class="payment-option-input" checked>
                                <label for="payment_midtrans" class="payment-option-label">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1 fw-bold">Online Payment (Midtrans)</h6>
                                            <small class="text-muted" style="font-size: 12px;">
                                                Transfer Bank (BCA, BRI, Mandiri, BNI), E-Wallet (GoPay, ShopeePay), QRIS, & Kartu Kredit.
                                            </small>
                                        </div>
                                        {{-- Anda bisa menambahkan ikon jika mau --}}
                                        <i class="ti ti-credit-card text-success fs-3"></i>
                                    </div>
                                </label>
                            </div>
                        </div>
                        {{-- AKHIR UPDATE --}}

                    </div>
                </div>

                {{-- Input tersembunyi untuk total & ongkir --}}
                 <input type="hidden" name="shipping_cost" id="shipping_cost" value="0">
                 <input type="hidden" name="total_payment" id="total_payment" value="{{ $pemesanan->total_harga }}">

                <div class="checkout-footer">
                    <button type="submit" class="cta-button">Lanjut ke Pembayaran</button>
                </div>
            </form>
        </div>
    </section>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const provinceSelect = document.getElementById('province_id');
    const citySelect = document.getElementById('city_id');
    const courierSelect = document.getElementById('courier');
    const shippingOptionsDiv = document.getElementById('shipping-options');
    const shippingCostDisplay = document.getElementById('shipping-cost-display');
    const totalPaymentDisplay = document.getElementById('total-payment-display');
    const hiddenShippingCost = document.getElementById('shipping_cost');
    const hiddenTotalPayment = document.getElementById('total_payment');
    const baseProductPrice = parseFloat("{{ $pemesanan->total_harga }}");
    const formatter = new Intl.NumberFormat('id-ID');

    function formatRupiah(number) {
        return 'Rp ' + formatter.format(number);
    }

    // 1. Load Kota saat Provinsi dipilih
    provinceSelect.addEventListener('change', function() {
        const provinceId = this.value;
        citySelect.innerHTML = '<option value="">Memuat...</option>';
        citySelect.disabled = true;
        shippingOptionsDiv.innerHTML = ''; 
        updateTotalDisplay(0); 

        if (provinceId) {
            axios.get('{{ route("api.cities") }}', { params: { province_id: provinceId } })
                .then(function(response) {
                    citySelect.innerHTML = '<option value="">Pilih Kota/Kabupaten</option>';
                    // Menggunakan key 'id' dan 'name' sesuai API Komerce V2
                    response.data.forEach(function(city) {
                        const option = new Option(city.name, city.id);
                        citySelect.add(option);
                    });
                    citySelect.disabled = false;
                })
                .catch(function(error) {
                    console.error('Error fetching cities:', error);
                    citySelect.innerHTML = '<option value="">Gagal memuat kota</option>';
                });
        } else {
             citySelect.innerHTML = '<option value="">Pilih Kota/Kabupaten</option>';
        }
    });

    // 2. Hitung Ongkir saat Kota/Kurir berubah
    function calculateShipping() {
        const cityId = citySelect.value;
        const courier = courierSelect.value;
        const weight = 1000; // Berat default 1kg
        const originCityId = 152; // Ganti dengan ID kota asal toko Anda

        shippingOptionsDiv.innerHTML = '<p>Menghitung ongkir...</p>';
        updateTotalDisplay(0);

        if (cityId && courier && originCityId) {
            axios.post('{{ route("api.shipping.cost") }}', {
                origin: originCityId,
                destination: cityId,
                weight: weight,
                courier: courier
            })
            .then(function(response) {
                shippingOptionsDiv.innerHTML = ''; 

                // Logika Perbaikan untuk API Komerce V2
                if (response.data && Array.isArray(response.data) && response.data.length > 0) {
                     shippingOptionsDiv.innerHTML = '<h5>Pilih Layanan Pengiriman:</h5>';
                     
                     response.data.forEach(function(service, index) {
                         const cost = service.cost; 
                         const etd = service.etd; 
                         const isChecked = index === 0 ? 'checked' : ''; 
                         
                         const radioHtml = `
                             <div class="form-check mb-2">
                               <input class="form-check-input" type="radio" name="shipping_service" id="service-${index}" value="${cost}" data-service="${service.service}" ${isChecked} onchange="updateTotalDisplay(${cost})">
                               <label class="form-check-label" for="service-${index}">
                                 <strong>${service.service}</strong> - ${formatRupiah(cost)} <br>
                                 <small class="text-muted">(Estimasi ${etd})</small>
                               </label>
                             </div>
                         `;
                         shippingOptionsDiv.innerHTML += radioHtml;
                         
                         // Otomatis update total dengan layanan pertama
                         if(isChecked) {
                            updateTotalDisplay(cost); 
                         }
                     });
                 } else {
                     shippingOptionsDiv.innerHTML = '<p class="text-danger">Layanan pengiriman tidak tersedia.</p>';
                 }
            })
            .catch(function(error) {
                 console.error('Error calculating shipping:', error);
                 shippingOptionsDiv.innerHTML = '<p class="text-danger">Gagal menghitung ongkir.</p>';
            });
        } else {
            shippingOptionsDiv.innerHTML = '';
        }
    }

    citySelect.addEventListener('change', calculateShipping);
    courierSelect.addEventListener('change', calculateShipping);
    
    // 3. Fungsi Update Total Harga
    window.updateTotalDisplay = function(shippingCost) {
        const numericShippingCost = parseFloat(shippingCost) || 0;
        const totalPayment = baseProductPrice + numericShippingCost;

        shippingCostDisplay.innerText = formatRupiah(numericShippingCost);
        totalPaymentDisplay.innerText = formatRupiah(totalPayment);
        hiddenShippingCost.value = numericShippingCost;
        hiddenTotalPayment.value = totalPayment;
    }
});
</script>
@endsection