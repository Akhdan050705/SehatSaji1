@extends('user.layouts.app')

@section('content')

{{-- Bagian Hero --}}
<section class="about-hero" style="background-image: url('{{ asset('user/images/about-hero-bg.jpg') }}');">
    <div class="container">
        <h1 style="color: #fff;">About Us</h1>
    </div>
</section>

{{-- Bagian Konten --}}
<div class="page-content">
    
    <section class="content-section">
        <div class="container">
            <div class="two-column">
                <div class="column-text">
                    <h2>Free Konsultasi dengan Ahli Gizi Pilihan</h2>
                    <p>Di SehatSaji, kami paham bahwa setiap orang memiliki kebutuhan gizi yang berbeda. Itulah mengapa kami tidak hanya menyajikan makanan, tetapi juga memberikan layanan konsultasi gizi secara gratis untuk setiap pelanggan.</p>
                </div>
                <div class="column-image">
                    <img src="{{ asset('user/images/about-consult.jpg') }}" alt="Konsultasi Ahli Gizi">
                </div>
            </div>
        </div>
    </section>

    <section class="content-section video-section" style="background-image: url('{{ asset('user/images/about-video-bg.jpg') }}');">
        <div class="play-button-overlay">
            <a href="{{ asset('user/videos/produksi.mp4') }}" class="play-button"><i class="ti ti-player-play"></i></a>
            <span>Watch Video</span>
        </div>
    </section>

    <section class="content-section">
        <div class="container">
            <div class="two-column reverse">
                <div class="column-image">
                    <img src="{{ asset('user/images/about-customize.jpg') }}" alt="Customize Your Meal">
                </div>
                <div class="column-text">
                    <h2>Customize Your Meal</h2>
                    <p>Kami percaya bahwa makanan sehat tidak boleh terasa membosankan. Fitur Personal Customization SehatSaji siap merancang menu yang memungkinkan Anda menyesuaikan porsi, bahan, dan rasa sesuai dengan kebutuhan gizi, preferensi, dan tujuan kesehatan Anda.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="content-section testimonials-section" style="background-image: url('{{ asset('user/images/feedback-bg.jpg') }}');">
        <div class="container">
            <h2>Feedback from Customers</h2>
            <div class="testimonial-container">
                <div class="testimonial-card">
                    <p>"Kateringnya enak-enak, timbangan jadi ideal dan ga gampang sakit. Bonusnya, kulit jadi kelihatan lebih cerah! Makasih banyak SehatSaji!"</p>
                    <div class="author">
                        <img src="{{ asset('user/images/customer-1.jpg') }}" alt="Bagas Iryawan">
                        <span>Bagas Iryawan</span>
                    </div>
                </div>
                <div class="testimonial-card">
                    <p>"Dulu setiap hari bingung mau makan apa. Sejak langganan SehatSaji, makan siang jadi terjamin enak, sehat, dan selalu on-time. Mantap!"</p>
                    <div class="author">
                        <img src="{{ asset('user/images/customer-2.jpg') }}" alt="Dela Hapsari">
                        <span>Dela Hapsari</span>
                    </div>
                </div>
                <div class="testimonial-card">
                    <p>"Dulu setiap hari bingung mau makan apa. Sejak langganan SehatSaji, makan siang jadi terjamin enak, sehat, dan selalu on-time. Mantap!"</p>
                    <div class="author">
                        <img src="{{ asset('user/images/customer-2.jpg') }}" alt="Dela Hapsari">
                        <span>Dela Hapsari</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection