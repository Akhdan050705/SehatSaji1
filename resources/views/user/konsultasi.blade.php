@extends('user.layouts.app')

@section('content')

{{-- Bagian Hero --}}
<section class="about-hero" style="background-image: url('{{ asset('user/images/about-hero-bg.jpg') }}');">
    <div class="container">
        <h1 style="color: #fff;">Konsultasi Gizi</h1>
    </div>
</section>

{{-- Bagian Konten Utama --}}
<div class="page-content">
    <section class="content-section">
        <div class="container">

            {{-- Bagian Perkenalan Dokter --}}
            <div class="two-column">
                <div class="column-text">
                    <h2>Dr. Rina Anggraini, S.Gz., M.Gz.</h2>
                    <h3 class="subtitle">Ahli Gizi Klinis & Konsultan Pola Makan Sehat</h3>
                    <p>
                        Halo! Saya Rina Anggraini, seorang ahli gizi lulusan Magister Gizi dari Universitas Indonesia. Dengan pengalaman lebih dari 8 tahun di bidang gizi klinis dan komunitas, saya berkomitmen membantu individu memahami dan menerapkan pola makan yang sehat, seimbang, dan berkelanjutan.
                    </p>
                    <p>
                        Saya telah menangani lebih dari 1.000 klien dengan berbagai kebutuhan: dari menurunkan berat badan, menangani diabetes, hingga membantu ibu hamil menjaga asupan gizi optimal.
                    </p>
                </div>
                <div class="column-image">
                    <img src="{{ asset('user/images/doctor-profile.png') }}" alt="Foto Dr. Rina Anggraini">
                </div>
            </div>

            <hr class="section-divider">

            {{-- Bagian Penjelasan --}}
            <div class="consultation-details">
                <h3>Pentingnya Gizi</h3>
                <p>
                    Bagi saya, gizi bukan sekadar angka di label makanan. Gizi adalah fondasi utama hidup sehat. Makanan yang tepat bisa menjadi "obat alami" untuk tubuh. Sayangnya, banyak orang belum memahami cara memilih dan mengatur pola makan yang sesuai dengan kebutuhan tubuhnya. Itulah mengapa edukasi gizi sangat penting—agar setiap orang dapat membuat keputusan yang lebih bijak terhadap apa yang mereka konsumsi setiap hari.
                </p>

                <h3>Kenapa Konsultasi dengan Saya?</h3>
                <p>
                    Saya tidak hanya memberikan saran umum. Saya akan menganalisis kebutuhan unik tubuh Anda, memperhitungkan kebiasaan, gaya hidup, dan tujuan pribadi Anda. Pendekatan saya berbasis bukti ilmiah, namun tetap fleksibel dan realistis untuk diterapkan dalam kehidupan sehari-hari.
                </p>
                <p>
                    Yuk mulai perjalanan sehatmu bersama saya! Klik tombol konsultasi dan saya siap mendampingi Anda menuju hidup lebih sehat dan seimbang.
                </p>
            </div>
            
            {{-- Tombol Aksi --}}
            <div class="cta-section">
                <a href="{{ route('user.chat') }}" class="cta-button">Live Chat</a>
            </div>

        </div>
    </section>
</div>
@endsection