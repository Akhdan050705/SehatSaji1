@extends('user.layouts.app')

@section('content')

{{-- Bagian Hero --}}
<section class="about-hero" style="background-image: url('{{ asset('user/images/about-hero-bg.jpg') }}');">
    <div class="container">
        <h1 style="color: #fff;">Our Services</h1>
    </div>
</section>

{{-- Bagian Konten --}}
<div class="page-content">
    <section class="content-section">
        <div class="container">
            <div class="section-header">
                <h2>Our Services</h2>
                <p>Kami percaya bahwa makan sehat seharusnya mudah, fleksibel, dan menyenangkan. Untuk itu, kami menghadirkan berbagai layanan yang dirancang khusus untuk membantu Anda menjalani gaya hidup sehat dengan nyaman, tanpa harus mengorbankan rasa maupun waktu.</p>
            </div>

            <div class="services-grid">

                <a href="{{ route('user.customize') }}" class="service-card">
                    <i class="ti ti-user-plus"></i>
                    <h3>Personalized Customize</h3>
                    <p>Memungkinkan Anda bisa memilih sendiri menu harian berdasarkan target kalori, hingga menghindari bahan-bahan tertentu yang tidak Anda sukai.</p>
                </a>

                <a href="{{ route('user.menu', ['kategori' => 12]) }}" class="service-card">
                    <i class="ti ti-heartbeat"></i>
                    <h3>Healthy Diet</h3>
                    <p>Khusus untuk Anda yang ingin menjaga berat badan ideal, memperbaiki pola makan, dan ingin menjalani program diet.</p>
                </a>
                
                <a href="{{ route('user.menu', ['kategori' => 13]) }}" class="service-card">
                    <i class="ti ti-plus"></i>
                    <h3>Medical</h3>
                    <p>Untuk mendukung kondisi kesehatan tertentu, baik untuk pemulihan setelah sakit, maupun menjaga kestabilan kondisi tubuh.</p>
                </a>

                <a href="{{ route('user.menu', ['kategori' => 14]) }}" class="service-card">
                    <i class="ti ti-confetti"></i>
                    <h3>Acara</h3>
                    <p>Cocok untuk memenuhi kebutuhan konsumsi di berbagai jenis acara seperti rapat kantor, seminar, arisan, hingga perayaan pribadi.</p>
                </a>

                <a href="{{ route('user.menu', ['kategori' => 15]) }}" class="service-card">
                    <i class="ti ti-clipboard-list"></i>
                    <h3>Meal Plan</h3>
                    <p>Dirancang khusus untuk Anda yang ingin menjalani pola makan sehat secara konsisten tanpa harus repot memasak atau menghitung kalori.</p>
                </a>

            </div>
        </div>
    </section>
</div>
@endsection