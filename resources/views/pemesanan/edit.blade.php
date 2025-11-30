@extends('utama')

@section('content')
<div class="card">
    <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">Edit Pemesanan: {{ $pemesanan->kode_booking }}</h5>
        <form action="{{ route('pemesanan.update', $pemesanan->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="pelanggan_id" class="form-label">Pelanggan</label>
                <select name="pelanggan_id" id="pelanggan_id" class="form-select" required>
                    @foreach ($pelanggan as $p)
                        <option value="{{ $p->id }}" {{ $pemesanan->pelanggan_id == $p->id ? 'selected' : '' }}>
                            {{ $p->nama_lengkap }} ({{ $p->email }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="wisata_id" class="form-label">Produk (Wisata)</label>
                <select name="wisata_id" id="wisata_id" class="form-select" required>
                    @foreach ($produk as $p)
                        <option value="{{ $p->id_produk }}" {{ $pemesanan->wisata_id == $p->id_produk ? 'selected' : '' }}>
                            {{ $p->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="created_at" class="form-label">Tanggal Kunjungan</label>
                <input type="date" name="created_at" id="created_at" class="form-control" value="{{ $pemesanan->created_at }}" required>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="jumlah_tiket" class="form-label">Jumlah Tiket</label>
                    <input type="number" name="jumlah_tiket" id="jumlah_tiket" class="form-control" value="{{ $pemesanan->jumlah_tiket }}" required min="1">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="total_harga" class="form-label">Total Harga</label>
                    <input type="number" name="total_harga" id="total_harga" class="form-control" value="{{ $pemesanan->total_harga }}" required>
                </div>
            </div>
            <div class="mb-3">
                <label for="status_pemesanan" class="form-label">Status</label>
                <select name="status_pemesanan" id="status_pemesanan" class="form-select" required>
                    <option value="pending" {{ $pemesanan->status_pemesanan == 'belum lunas' ? 'selected' : '' }}>Belum Lunas</option>
                    <option value="confirmed" {{ $pemesanan->status_pemesanan == 'lunas' ? 'selected' : '' }}>Lunas</option>
                    <option value="cancelled" {{ $pemesanan->status_pemesanan == 'gagal' ? 'selected' : '' }}>Gagal</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Update</button>
            <a href="{{ route('pemesanan.index') }}" class="btn btn-light">Batal</a>
        </form>
    </div>
</div>
@endsection