@extends('utama')

@section('content')
<div class="card w-100">
    <div class="card-body p-4">
        <h5 class="card-title fw-semibold mb-4">Manajemen Produk</h5>
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <a href="{{ route('produk.create') }}" class="btn btn-primary mb-3">Tambah Produk</a>

        <div class="mb-3">
            <label for="filter-kategori" class="form-label">Filter Berdasarkan Kategori</label>
            <select id="filter-kategori" class="form-select" style="width: 250px;">
                <option value="">Semua Kategori</option>
                @foreach ($kategoris as $item)
                    <option value="{{ $item->id_kategori }}">{{ $item->nama_kategori }}</option>
                @endforeach
            </select>
        </div>
        
        <div class="table-responsive">
            <table id="produkTable" class="table table-bordered text-nowrap mb-0 align-middle">
                <thead class="fs-4">
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama Produk</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        var table = $('#produkTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('produk.data') }}", // URL ke sumber data
                data: function (d) {
                    d.kategori_id = $('#filter-kategori').val(); // Kirim ID kategori
                }
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'foto', name: 'foto', orderable: false, searchable: false },
                { data: 'nama', name: 'nama' },
                { data: 'kategori', name: 'kategori.nama_kategori' },
                { data: 'harga_formatted', name: 'harga' },
                { data: 'deskripsi', name: 'deskripsi' },
                { data: 'aksi', name: 'aksi', orderable: false, searchable: false },
            ]
        });

        // Event listener untuk filter
        $('#filter-kategori').on('change', function() {
            table.draw();
        });
    });
</script>
@endsection