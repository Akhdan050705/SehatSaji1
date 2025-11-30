@extends('utama')

@section('content')
<div class="card">
    <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">Tambah Produk Baru</h5>
        <div class="card p-4">
            <form method="POST" action="{{ route('produk.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="nama" class="form-label fw-semibold">Nama Produk</label>
                        <input type="text" class="form-control" id="nama" name="nama" value="{{ old('nama') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="id_kategori" class="form-label fw-semibold">Kategori</label>
                        <select class="form-select" id="id_kategori" name="id_kategori" required>
                            <option value="">Pilih Kategori</option>
                            @foreach ($kategoris as $item)
                                <option value="{{ $item->id_kategori }}">{{ $item->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label for="deskripsi" class="form-label fw-semibold">Deskripsi Produk</label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" required>{{ old('deskripsi') }}</textarea>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        {{-- PERUBAHAN DI SINI --}}
                        <label for="foto" class="form-label fw-semibold">Foto Produk (Bisa lebih dari satu)</label>
                        <input type="file" class="form-control" id="foto" name="foto[]" accept="image/*" multiple required>
                    </div>
                    <div class="col-md-6">
                        <label for="harga" class="form-label fw-semibold">Harga</label>
                        <div class="input-group">
                            <span class="input-group-text">Rp</span>
                            <input type="text" class="form-control" id="harga-formatted" value="{{ old('harga') }}" required>
                            <input type="hidden" name="harga" id="harga" value="{{ old('harga') }}">
                        </div>
                    </div>
                </div>
                <div class="d-flex justify-content-end gap-3">
                    <a href="{{ route('produk.index') }}" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
{{-- Salin semua script dari file create.blade.php Anda yang lama ke sini --}}
{{-- Kode JavaScript Anda untuk Select2 dan Cleave.js sudah benar --}}
<script>
    $(document).ready(function() {
        $('#id_kategori').select2({ theme: 'bootstrap-5' });
        var cleave = new Cleave('#harga-formatted', { numeral: true, numeralThousandsGroupStyle: 'thousand' });
        $('#harga-formatted').on('input', function() {
            $('#harga').val(cleave.getRawValue());
        });
        let oldHarga = "{{ old('harga') }}";
        if (oldHarga) {
            cleave.setRawValue(oldHarga);
            $('#harga').val(oldHarga);
        }
    });
</script>
@endsection