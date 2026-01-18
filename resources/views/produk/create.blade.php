@extends('utama')

@section('content')
<div class="card">
    <div class="card-body">
        <h5 class="card-title fw-semibold mb-4">Tambah Produk Baru</h5>
        <div class="card p-4">
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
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

                {{-- TAMBAHAN: FORM TIPE PRODUK (Hidden by Default) --}}
                <div class="mb-3" id="tipe-produk-container" style="display: none;">
                    <label for="id_tipe_produk" class="form-label fw-semibold">Tipe Produk (Khusus Customize)</label>
                    
                    {{-- Perhatikan name="id_tipe_produk" dan id="id_tipe_produk" --}}
                    <select class="form-select" id="id_tipe_produk" name="id_tipe_produk">
                        <option value="">Pilih Tipe (Protein/Sayur/dll)</option>
                        @foreach ($tipeProduks as $tipe)
                            <option value="{{ $tipe->id }}">{{ $tipe->nama_tipe }}</option>
                        @endforeach
                    </select>
                </div>
                {{-- END TAMBAHAN --}}

                <div class="mb-3">
                    <label for="deskripsi" class="form-label fw-semibold">Deskripsi Produk</label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="4" required>{{ old('deskripsi') }}</textarea>
                </div>
                <div class="card bg-light border-0 p-3 mb-3">
                    <h6 class="fw-semibold mb-3">Informasi Nilai Gizi (Opsional)</h6>
                    <div class="row">
                        <div class="col-md-4">
                            <label for="protein" class="form-label small">Protein</label>
                            <input type="text" class="form-control" id="protein" name="protein" placeholder="Cth: ± 80 gram" value="{{ old('protein') }}">
                        </div>
                        <div class="col-md-4">
                            <label for="kalori" class="form-label small">Kalori</label>
                            <input type="text" class="form-control" id="kalori" name="kalori" placeholder="Cth: ± 280 kkal" value="{{ old('kalori') }}">
                        </div>
                        <div class="col-md-4">
                            <label for="lemak" class="form-label small">Lemak</label>
                            <input type="text" class="form-control" id="lemak" name="lemak" placeholder="Cth: ± 9 gram" value="{{ old('lemak') }}">
                        </div>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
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
<script>
    $(document).ready(function() {
        // Inisialisasi Select2
        $('#id_kategori').select2({ theme: 'bootstrap-5' });
        $('#id_tipe').select2({ theme: 'bootstrap-5' }); // Inisialisasi juga untuk tipe

        // Format Uang Cleave.js
        var cleave = new Cleave('#harga-formatted', { numeral: true, numeralThousandsGroupStyle: 'thousand' });
        $('#harga-formatted').on('input', function() {
            $('#harga').val(cleave.getRawValue());
        });
        let oldHarga = "{{ old('harga') }}";
        if (oldHarga) {
            cleave.setRawValue(oldHarga);
            $('#harga').val(oldHarga);
        }

        // --- LOGIKA UNTUK MENAMPILKAN TIPE PRODUK ---
        // Ambil ID Kategori Personal Customize dari Controller
        const customCatId = "{{ $customCatId }}"; 
        
        // Fungsi cek saat dropdown berubah
        $('#id_kategori').on('change', function() {
            let selectedId = $(this).val();

            // Jika ID yang dipilih sama dengan ID Personal Customize
            if(selectedId == customCatId) {
                $('#tipe-produk-container').slideDown(); // Munculkan
                $('#id_tipe').prop('required', true);    // Wajib diisi
            } else {
                $('#tipe-produk-container').slideUp();   // Sembunyikan
                $('#id_tipe').val('').trigger('change'); // Reset pilihan
                $('#id_tipe').prop('required', false);   // Tidak wajib
            }
        });

        // Trigger change saat halaman load (misal saat edit atau validation error redirect)
        $('#id_kategori').trigger('change');
    });
</script>
@endsection