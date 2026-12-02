@extends('layouts.public')

@section('title', 'The Nice Park Rumpin — Wisata Alam Keluarga & Edukasi Sekolah')

@section('content')
<div class="container py-4 py-lg-5">
    @include('partials.flash')

    <!-- Hero Section -->
    <section class="hero-npr p-4 p-md-5 mb-5 shadow-sm">
        <div class="row align-items-center gy-4">
            <div class="col-lg-7">
                <span class="badge bg-white text-npr rounded-pill px-3 py-2 mb-3 fw-semibold">
                    <i class="bi bi-geo-alt-fill me-1"></i> Rumpin, Kabupaten Bogor
                </span>
                <h1 class="display-5 fw-bold mb-3">
                    Nikmati Segarnya Wisata Alam &amp; Edukasi di The Nice Park Rumpin
                </h1>
                <p class="lead opacity-90 mb-4">
                    Destinasi rekreasi keluarga bernuansa alam hijau, wahana bermain anak, mini zoo, dan program field trip edukatif untuk rombongan sekolah.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('tickets.index') }}" class="btn btn-light text-npr fw-bold px-4 py-2">
                        <i class="bi bi-ticket-perforated-fill me-2"></i>Beli Tiket Wisata
                    </a>
                    <a href="{{ route('school-packages.index') }}" class="btn btn-outline-light fw-semibold px-4 py-2">
                        <i class="bi bi-mortarboard-fill me-2"></i>Paket Kunjungan Sekolah
                    </a>
                </div>
            </div>
            <div class="col-lg-5">
                <!-- Kotak pembungkus utama dengan efek cahaya/glow putih -->
                <div class="bg-white bg-opacity-10 border border-white border-opacity-25 rounded-4 p-4 transition-hover"
                    style="transition: all 0.4s ease; box-shadow: 0 0 15px rgba(255, 255, 255, 0.1);"
                    onmouseover="this.style.boxShadow='0 0 30px rgba(255, 255, 255, 0.5)'; this.style.borderColor='rgba(255, 255, 255, 0.6)';"
                    onmouseout="this.style.boxShadow='0 0 15px rgba(255, 255, 255, 0.1)'; this.style.borderColor='rgba(255, 255, 255, 0.25)';">

                    <div class="row g-3 text-center">

                        <!-- Kartu 1: Hover naik, agak miring ke kanan, dan lebih terang -->
                        <div class="col-6">
                            <div class="p-3 rounded-3 bg-white bg-opacity-10 h-100"
                                style="transition: all 0.3s ease; cursor: pointer;"
                                onmouseover="this.style.transform='translateY(-6px) rotate(2deg)'; this.style.backgroundColor='rgba(255,255,255,0.3)';"
                                onmouseout="this.style.transform='translateY(0) rotate(0deg)'; this.style.backgroundColor='rgba(255,255,255,0.1)';">
                                <i class="bi bi-tree fs-2 d-block mb-1"></i>
                                <div class="fw-bold">Panorama Hijau</div>
                                <small class="opacity-75">Udara sejuk & asri</small>
                            </div>
                        </div>

                        <!-- Kartu 2: Hover naik, agak miring ke kiri, dan lebih terang -->
                        <div class="col-6">
                            <div class="p-3 rounded-3 bg-white bg-opacity-10 h-100"
                                style="transition: all 0.3s ease; cursor: pointer;"
                                onmouseover="this.style.transform='translateY(-6px) rotate(-2deg)'; this.style.backgroundColor='rgba(255,255,255,0.3)';"
                                onmouseout="this.style.transform='translateY(0) rotate(0deg)'; this.style.backgroundColor='rgba(255,255,255,0.1)';">
                                <i class="bi bi-emoji-smile fs-2 d-block mb-1"></i>
                                <div class="fw-bold">Ramah Anak</div>
                                <small class="opacity-75">Playground & Mini Zoo</small>
                            </div>
                        </div>

                        <!-- Kartu 3: Hover naik, agak miring ke kanan, dan lebih terang -->
                        <div class="col-6">
                            <div class="p-3 rounded-3 bg-white bg-opacity-10 h-100"
                                style="transition: all 0.3s ease; cursor: pointer;"
                                onmouseover="this.style.transform='translateY(-6px) rotate(2deg)'; this.style.backgroundColor='rgba(255,255,255,0.3)';"
                                onmouseout="this.style.transform='translateY(0) rotate(0deg)'; this.style.backgroundColor='rgba(255,255,255,0.1)';">
                                <i class="bi bi-qr-code-scan fs-2 d-block mb-1"></i>
                                <div class="fw-bold">E-Ticket Instan</div>
                                <small class="opacity-75">Tanpa antre loket</small>
                            </div>
                        </div>

                        <!-- Kartu 4: Hover naik, agak miring ke kiri, dan lebih terang -->
                        <div class="col-6">
                            <div class="p-3 rounded-3 bg-white bg-opacity-10 h-100"
                                style="transition: all 0.3s ease; cursor: pointer;"
                                onmouseover="this.style.transform='translateY(-6px) rotate(-2deg)'; this.style.backgroundColor='rgba(255,255,255,0.3)';"
                                onmouseout="this.style.transform='translateY(0) rotate(0deg)'; this.style.backgroundColor='rgba(255,255,255,0.1)';">
                                <i class="bi bi-bus-front fs-2 d-block mb-1"></i>
                                <div class="fw-bold">Rombongan Sekolah</div>
                                <small class="opacity-75">Paket edukasi terarah</small>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Highlight Fasilitas & Aktivitas -->
    <section class="mb-5">
        <div class="text-center mb-4">
            <h2 class="h3 fw-bold">Aktivitas &amp; Fasilitas Unggulan</h2>
            <p class="text-muted">Beragam pengalaman seru untuk keluarga maupun rombongan pelajar</p>
        </div>
        <div class="row g-3 g-md-4">
            <div class="col-sm-6 col-lg-3">
                <div class="card card-npr facility-card h-100 overflow-hidden border-0 shadow-sm">
                    <div class="facility-img-wrap">
                        <img src="{{ asset('images/fasilitas-panorama.jpg') }}" alt="Taman & Spot Panorama">
                    </div>
                    <div class="card-body p-3">
                        <h3 class="h6 fw-bold mb-1">Taman &amp; Spot Panorama</h3>
                        <p class="text-muted small mb-0">Area taman terbuka hijau dengan jembatan pandang perbukitan dan spot foto keluarga.</p>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card card-npr facility-card h-100 overflow-hidden border-0 shadow-sm">
                    <div class="facility-img-wrap">
                        <img src="{{ asset('images/fasilitas-mini-zoo.jpg') }}" alt="Mini Zoo & Edukasi Satwa">
                    </div>
                    <div class="card-body p-3">
                        <h3 class="h6 fw-bold mb-1">Mini Zoo &amp; Edukasi Satwa</h3>
                        <p class="text-muted small mb-0">Interaksi langsung memberi makan kelinci, domba, dan satwa jinak bersama pemandu.</p>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card card-npr facility-card h-100 overflow-hidden border-0 shadow-sm">
                    <div class="facility-img-wrap">
                        <img src="{{ asset('images/fasilitas-playground.jpg') }}" alt="Playground & Rainbow Slide">
                    </div>
                    <div class="card-body p-3">
                        <h3 class="h6 fw-bold mb-1">Playground &amp; Rainbow Slide</h3>
                        <p class="text-muted small mb-0">Area bermain anak yang aman dan wahana seluncuran warna-warni favorit pengunjung.</p>
                    </div>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card card-npr facility-card h-100 overflow-hidden border-0 shadow-sm">
                    <div class="facility-img-wrap">
                        <img src="{{ asset('images/fasilitas-saung-kuliner.jpg') }}" alt="Saung Santai & Kuliner">
                    </div>
                    <div class="card-body p-3">
                        <h3 class="h6 fw-bold mb-1">Saung Santai &amp; Kuliner</h3>
                        <p class="text-muted small mb-0">Tersedia saung keluarga, area piknik, musala, toilet bersih, serta parkir bus luas.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>




</div>
@endsection