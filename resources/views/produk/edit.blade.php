@extends('utama')

@section('content')
<div class="card">
    <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">Edit Produk</h5>
        <div class="card p-4">
            <form method="POST" action="{{ route('produk.update', $produk->id_produk) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                {{-- ... Input untuk nama, kategori, deskripsi, harga (sama seperti create.blade.php, tapi dengan value dari $produk) ... --}}
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="nama" class="form-label fw-semibold">Nama Produk</label>
                        <input type="text" class="form-control" id="nama" name="nama" value="{{ old('nama', $produk->nama) }}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="id_kategori" class="form-label fw-semibold">Kategori Produk</label>
                        <select class="form-select" id="id_kategori" name="id_kategori" required>
                            @foreach ($kategoris as $item)
                                <option value="{{ $item->id_kategori }}" {{ $produk->id_kategori == $item->id_kategori ? 'selected' : '' }}>
                                    {{ $item->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                 <div class="mb-3">
                    <label for="deskripsi" class="form-label fw-semibold">Deskripsi Produk</label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" required>{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                </div>
                <div class="mb-3">
                     <label for="harga" class="form-label fw-semibold">Harga</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="text" class="form-control" id="harga-formatted" required>
                        <input type="hidden" name="harga" id="harga">
                    </div>
                </div>

                {{-- GALERI FOTO YANG SUDAH ADA --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Galeri Foto Saat Ini</label>
                    <div class="row">
                        @forelse($produk->galeri as $foto)
                            <div class="col-md-3 mb-2">
                                <img src="{{ asset('storage/' . $foto->path_foto) }}" alt="Foto Produk" class="img-fluid rounded">
                                {{-- Tambahkan tombol hapus jika perlu --}}
                            </div>
                        @empty
                            <p>Belum ada foto galeri.</p>
                        @endforelse
                    </div>
                </div>

                {{-- UPLOAD FOTO BARU --}}
                <div class="mb-3">
                    <label for="foto" class="form-label fw-semibold">Tambah Foto Baru (opsional)</label>
                    <input type="file" class="form-control" id="foto" name="foto[]" accept="image/*" multiple>
                </div>

                <div class="d-flex justify-content-end gap-3">
                    <a href="{{ route('produk.index') }}" class="btn btn-light">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
{{-- Kode JavaScript Anda untuk Select2 dan Cleave.js sudah benar --}}
<script>
    $(document).ready(function() {
        $('#id_kategori').select2({ theme: 'bootstrap-5' });
        var cleave = new Cleave('#harga-formatted', { numeral: true, numeralThousandsGroupStyle: 'thousand' });
        $('#harga-formatted').on('input', function() {
            $('#harga').val(cleave.getRawValue());
        });
        let initialHarga = "{{ old('harga', $produk->harga) }}";
        if (initialHarga) {
            cleave.setRawValue(initialHarga);
            $('#harga').val(initialHarga);
        }
    });
</script>
@endsection