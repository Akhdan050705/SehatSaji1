@extends('utama')

@section('content')
<div class="card">
    <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">Data Pemesanan</h5>
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <a href="{{ route('pemesanan.create') }}" class="btn btn-primary mb-3">Tambah Pemesanan</a>
        <div class="table-responsive">
            <table class="table text-nowrap mb-0 align-middle">
                <thead class="fs-4">
                    <tr>
                        <th>Kode Booking</th>
                        <th>Pelanggan</th>
                        <th>Wisata</th>
                        <th>Tgl Kunjungan</th>
                        <th>Jumlah Porsi</th>
                        <th>Status</th>
                        <th>Total Harga</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pemesanan as $item)
                    <tr>
                        <td><p class="fw-semibold mb-0">{{ $item->kode_booking }}</p></td>
                        <td><p class="mb-0 fw-normal">{{ $item->pelanggan->nama_lengkap ?? 'N/A' }}</p></td>
                        <td><p class="mb-0 fw-normal">{{ $item->produk->nama ?? 'N/A' }}</p></td>
                        <td><p class="mb-0 fw-normal">{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y') }}</p></td>
                        <td><p class="mb-0 fw-normal">{{ $item->jumlah_tiket }}</p></td>
                        <td><span class="badge bg-primary">{{ $item->status_pemesanan }}</span></td>
                        <td><p class="mb-0 fw-normal">Rp {{ number_format($item->total_harga, 0, ',', '.') }}</p></td>
                        <td>
                            <div class="btn-group">
                                <a href="{{ route('pemesanan.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <button type="button" class="btn btn-info btn-sm dropdown-toggle dropdown-toggle-split" data-bs-toggle="dropdown" aria-expanded="false">
                                    <span class="visually-hidden">Ubah Status</span>
                                </button>
                                
                                <ul class="dropdown-menu">
                                    @foreach(['Sedang Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'] as $status)
                                        <li>
                                            <form action="{{ route('admin.pemesanan.updateStatus', $item->id) }}" method="POST" style="margin:0;">
                                                @csrf
                                                <input type="hidden" name="status_pemesanan" value="{{ $status }}">
                                                <button type="submit" class="dropdown-item">{{ $status }}</button>
                                            </form>
                                        </li>
                                    @endforeach
                                </ul>
                                
                                <form action="{{ route('pemesanan.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center">Data pemesanan belum ada</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection