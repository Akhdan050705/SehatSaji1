@extends('utama')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-sm border-0" style="border-radius: 20px;">
                <div class="card-body text-center p-5">
                    
                    {{-- Logo Tawk.to atau Ilustrasi Chat --}}
                    <div class="mb-4">
                        {{-- Menggunakan logo Tawk.to resmi agar jelas --}}
                        <img src="{{ asset('images/tawk-to.png') }}" alt="Tawk.to Logo" style="height: 60px; opacity: 0.8;">
                    </div>

                    <h2 class="fw-bold text-dark mb-3">Live Chat Management</h2>
                    
                    <p class="text-muted fs-5 mb-5" style="max-width: 700px; margin: 0 auto; line-height: 1.6;">
                        Sistem chat SehatSaji kini telah ditingkatkan menggunakan <strong>Tawk.to</strong>. <br>
                        Anda dapat memantau pengunjung website, membalas pesan pelanggan secara <em>real-time</em>, dan melihat riwayat percakapan melalui Dashboard Tawk.to.
                    </p>

                    {{-- Tombol Utama --}}
                    <div class="d-flex justify-content-center gap-3 mb-5">
                        <a href="https://dashboard.tawk.to" target="_blank" class="btn btn-success btn-lg px-5 py-3 rounded-pill fw-bold shadow-sm" style="background-color: #03a84e; border: none;">
                            <i class="ti ti-external-link me-2"></i> Buka Dashboard Chat
                        </a>
                    </div>

                    {{-- Info Tambahan / Tips --}}
                    <div class="row mt-5 pt-4 border-top">
                        <div class="col-md-4 mb-3">
                            <div class="p-3 rounded bg-light h-100">
                                <i class="ti ti-device-mobile-message fs-1 text-primary mb-3"></i>
                                <h5 class="fw-bold">Aplikasi Mobile</h5>
                                <p class="text-muted small mb-0">Download aplikasi Tawk.to di HP Anda untuk membalas chat dari mana saja.</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="p-3 rounded bg-light h-100">
                                <i class="ti ti-bell-ringing fs-1 text-warning mb-3"></i>
                                <h5 class="fw-bold">Notifikasi Real-time</h5>
                                <p class="text-muted small mb-0">Aktifkan suara notifikasi di browser agar tidak ketinggalan pesan masuk.</p>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="p-3 rounded bg-light h-100">
                                <i class="ti ti-users fs-1 text-info mb-3"></i>
                                <h5 class="fw-bold">Pantau Pengunjung</h5>
                                <p class="text-muted small mb-0">Lihat siapa yang sedang membuka website Anda saat ini secara langsung.</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection