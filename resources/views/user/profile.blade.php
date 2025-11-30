@extends('user.layouts.app')

@section('content')

<section class="profile-section">
    <div class="container">
        <div class="profile-card">
            <h3>Profil Saya</h3>
            <p class="subtitle">Perbarui informasi dan biodata Anda di sini.</p>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('user.profile.update') }}" method="POST">
                @csrf
                <div class="form-row">
                    <div class="input-group">
                        <label for="nama_lengkap">Nama Lengkap</label>
                        <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', $pelanggan->nama_lengkap) }}" required>
                    </div>
                    <div class="input-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $pelanggan->email) }}" required>
                    </div>
                </div>
                <div class="input-group">
                    <label for="nomor_telepon">Nomor Telepon</label>
                    <input type="text" id="nomor_telepon" name="nomor_telepon" value="{{ old('nomor_telepon', $pelanggan->nomor_telepon) }}">
                </div>
                <div class="input-group">
                    <label for="alamat">Alamat</label>
                    <textarea id="alamat" name="alamat" rows="3">{{ old('alamat', $pelanggan->alamat) }}</textarea>
                </div>

                <hr class="form-divider">
                <p class="subtitle">Ubah Password (kosongkan jika tidak ingin diubah)</p>
                <div class="form-row">
                    <div class="input-group">
                        <label for="password">Password Baru</label>
                        <input type="password" id="password" name="password">
                    </div>
                    <div class="input-group">
                        <label for="password_confirmation">Konfirmasi Password Baru</label>
                        <input type="password" id="password_confirmation" name="password_confirmation">
                    </div>
                </div>
                
                <button type="submit" class="profile-submit-btn">Simpan Perubahan</button>
            </form>
        </div>
    </div>
</section>

@endsection