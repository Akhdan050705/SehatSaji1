@extends('utama')

@section('content')
<div class="card">
    <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">Tambah Pemesanan Baru</h5>
        <form action="{{ route('pemesanan.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="pelanggan_id" class="form-label">Pelanggan</label>
                <select name="pelanggan_id" id="pelanggan_id" class="form-select" required>
                    <option value="">Pilih Pelanggan</option>
                    @foreach ($pelanggan as $p)
                        <option value="{{ $p->id }}">{{ $p->nama_lengkap }} ({{ $p->email }})</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="wisata_id" class="form-label">Produk (Menu)</label>
                <select name="wisata_id" id="wisata_id" class="form-select" required>
                    <option value="" data-harga="0">Menu</option>
                    @foreach ($produk as $p)
                        <option value="{{ $p->id_produk }}" data-harga="{{ $p->harga }}">{{ $p->nama }} (Rp {{ number_format($p->harga) }})</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="created_at" class="form-label">Tanggal Pemesanan</label>
                <input type="date" name="created_at" id="created_at" class="form-control" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="jumlah_tiket" class="form-label">Jumlah Porsi</label>
                    <input type="number" name="jumlah_tiket" id="jumlah_tiket" class="form-control" value="1" required min="1">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="total_harga" class="form-label">Total Harga</label>
                    <input type="number" name="total_harga" id="total_harga" class="form-control" required readonly>
                </div>
            </div>
            <div class="mb-3">
                <label for="status_pemesanan" class="form-label">Status</label>
                <select name="status_pemesanan" id="status_pemesanan" class="form-select" required>
                    <option value="Belum Lunas">Belum Lunas</option>
                    <option value="Lunas">Lunas</option>
                    <option value="Gagal">Gagal</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('pemesanan.index') }}" class="btn btn-light">Batal</a>
        </form>
    </div>
</div>
@endsection


@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        
        const wisataSelect = document.getElementById('wisata_id');
        const jumlahTiketInput = document.getElementById('jumlah_tiket');
        const totalHargaInput = document.getElementById('total_harga');

        function hitungTotal() {
            const selectedOption = wisataSelect.options[wisataSelect.selectedIndex];
            
            const hargaTiket = parseFloat(selectedOption.getAttribute('data-harga')) || 0;
            
            const jumlahTiket = parseInt(jumlahTiketInput.value) || 0;

            const totalHarga = hargaTiket * jumlahTiket;

            totalHargaInput.value = totalHarga;
        }

        wisataSelect.addEventListener('change', hitungTotal);
        jumlahTiketInput.addEventListener('input', hitungTotal);

        hitungTotal();
    });
</script>
@endsection