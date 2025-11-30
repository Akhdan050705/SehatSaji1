@extends('utama')

@section('content')
<div class="row">
    <div class="col-lg-12 d-flex align-items-stretch">
        <div class="card w-100">
            <div class="card-body p-4">
                <h5 class="card-title fw-semibold mb-4">Data Pelanggan</h5>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <a href="{{ route('pelanggan.create') }}" class="btn btn-primary mb-3">Tambah Pelanggan</a>
                <div class="table-responsive">
                    <table class="table text-nowrap mb-0 align-middle">
                        <thead class="fs-4">
                            <tr>
                                <th class="border-bottom-0"><p class="fw-semibold mb-0">No</p></th>
                                <th class="border-bottom-0"><p class="fw-semibold mb-0">Nama</p></th>
                                <th class="border-bottom-0"><p class="fw-semibold mb-0">Email</p></th>
                                <th class="border-bottom-0"><p class="fw-semibold mb-0">Telepon</p></th>
                                <th class="border-bottom-0"><p class="fw-semibold mb-0">Alamat</p></th>
                                <th class="border-bottom-0"><p class="fw-semibold mb-0">Aksi</p></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pelanggan as $item)
                                <tr>
                                    <td class="border-bottom-0"><p class="fw-semibold mb-0">{{ $loop->iteration }}</p></td>
                                    <td class="border-bottom-0"><p class="mb-0 fw-normal">{{ $item->nama_lengkap }}</p></td>
                                    <td class="border-bottom-0"><p class="mb-0 fw-normal">{{ $item->email }}</p></td>
                                    <td class="border-bottom-0"><p class="mb-0 fw-normal">{{ $item->nomor_telepon }}</p></td>
                                    <td class="border-bottom-0"><p class="mb-0 fw-normal">{{ $item->alamat }}</p></td>
                                    <td class="border-bottom-0">
                                        <div class="d-flex align-items-center gap-2">
                                            <a href="{{ route('pelanggan.edit', $item) }}" class="btn btn-sm btn-warning">Edit</a>
                                            <form action="{{ route('pelanggan.destroy', $item) }}" method="POST" onsubmit="return confirm('Anda yakin?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">Data pelanggan belum ada</td>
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