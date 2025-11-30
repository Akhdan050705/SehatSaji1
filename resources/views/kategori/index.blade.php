
@extends('utama')

@section('content')
<div class="row">
    <div class="col-lg-12 d-flex align-items-stretch">
        <div class="card w-100">
            <div class="card-body p-4">
                <h5 class="card-title fw-semibold mb-4">Kategori</h5>

                {{-- Menampilkan pesan sukses --}}
                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <a href="{{ route('kategori.create') }}" class="btn btn-primary mb-3">Tambah Kategori</a>
                <div class="table-responsive">
                    <table class="table text-nowrap mb-0 align-middle">
                        <thead class="fs-4">
                            <tr>
                                <th class="border-bottom-0"><p class="fw-semibold mb-0 fs-5">No</p></th>
                                <th class="border-bottom-0"><p class="fw-semibold mb-0 fs-5">Nama Kategori</p></th>
                                <th class="border-bottom-0"><p class="fw-semibold mb-0 fs-5">Aksi</p></th>
                            </tr>
                        </thead>
                        <tbody>
                            {{-- Looping data kategori menggunakan Blade --}}
                            @forelse ($kategori as $item)
                                <tr>
                                    <td class="border-bottom-0"><p class="fw-semibold mb-0">{{ $loop->iteration }}</p></td>
                                    <td class="border-bottom-0"><p class="fw-semibold mb-0 fs-5">{{ $item->nama_kategori }}</p></td>
                                    <td class="border-bottom-0">
                                        <div class="d-flex align-items-center gap-2">
                                            <a href="{{ route('kategori.edit', $item->id_kategori) }}" class="btn btn-warning btn-sm">Edit</a>
                                            <form action="{{ route('kategori.destroy', $item->id_kategori) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center">Kategori belum ada</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection