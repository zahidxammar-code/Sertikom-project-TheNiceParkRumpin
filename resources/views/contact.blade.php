@extends('layouts.public')

@section('title', 'Kontak — The Nice Park Rumpin')

@section('content')
<div class="container py-4 py-lg-5">
    @include('partials.flash')

    <!-- Page Header -->
    <div class="text-center mb-4 mb-lg-5">
        <span class="badge bg-npr-soft text-npr rounded-pill px-3 py-2 mb-3 fw-semibold">
            <i class="bi bi-headset me-1"></i> Hubungi Kami
        </span>
        <h1 class="h2 fw-bold">Kontak The Nice Park Rumpin</h1>
        <p class="text-muted col-lg-6 mx-auto mb-0">
            Ada pertanyaan, ingin info paket kunjungan, atau butuh bantuan? Kami siap membantu Anda.
        </p>
    </div>

    <div class="row g-4 align-items-stretch">

        {{-- ===== LEFT: Informasi Kontak ===== --}}
        <div class="col-lg-6">
            <div class="card card-npr border-0 shadow-sm h-100">
                <div class="card-body p-4 d-flex flex-column">
                    <h2 class="h5 fw-bold mb-1">Informasi Kontak</h2>
                    <p class="text-muted small mb-3">Pilih cara yang paling nyaman untuk Anda.</p>

                    <div class="d-flex flex-column flex-grow-1">

                        {{-- Alamat --}}
                        <div class="d-flex align-items-start gap-3 py-3 border-top">
                            <div class="rounded-3 bg-npr-soft text-npr d-flex align-items-center justify-content-center flex-shrink-0" style="width:44px;height:44px;">
                                <i class="bi bi-geo-alt-fill fs-5"></i>
                            </div>
                            <div class="min-w-0">
                                <div class="fw-semibold mb-1">Alamat</div>
                                <p class="text-muted small mb-0">Jl. Wisata Alam Rumpin No. 1, Rumpin, Kabupaten Bogor, Jawa Barat 16350</p>
                            </div>
                        </div>

                        {{-- WhatsApp --}}
                        <div class="d-flex align-items-start gap-3 py-3 border-top">
                            <div class="rounded-3 bg-npr-soft text-npr d-flex align-items-center justify-content-center flex-shrink-0" style="width:44px;height:44px;">
                                <i class="bi bi-whatsapp fs-5"></i>
                            </div>
                            <div class="min-w-0">
                                <div class="fw-semibold mb-1">WhatsApp</div>
                                <a href="https://wa.me/6281234567890" target="_blank" rel="noopener" class="text-npr text-decoration-none small fw-medium">
                                    +62 812-3456-7890
                                </a>
                                <p class="text-muted small mb-0 mt-1">Senin–Minggu, 08.00–17.00 WIB</p>
                            </div>
                        </div>

                        {{-- Email --}}
                        <div class="d-flex align-items-start gap-3 py-3 border-top">
                            <div class="rounded-3 bg-npr-soft text-npr d-flex align-items-center justify-content-center flex-shrink-0" style="width:44px;height:44px;">
                                <i class="bi bi-envelope-fill fs-5"></i>
                            </div>
                            <div class="min-w-0">
                                <div class="fw-semibold mb-1">Email</div>
                                <a href="mailto:contact@thenicepark.example" class="text-npr text-decoration-none small fw-medium text-break">
                                    contact@thenicepark.example
                                </a>
                                <p class="text-muted small mb-0 mt-1">Respons dalam 1×24 jam kerja</p>
                            </div>
                        </div>

                        {{-- Media Sosial --}}
                        <div class="d-flex align-items-start gap-3 py-3 border-top">
                            <div class="rounded-3 bg-npr-soft text-npr d-flex align-items-center justify-content-center flex-shrink-0" style="width:44px;height:44px;">
                                <i class="bi bi-share-fill fs-5"></i>
                            </div>
                            <div class="min-w-0">
                                <div class="fw-semibold mb-1">Media Sosial</div>
                                <div class="d-flex flex-wrap gap-3 mt-1">
                                    <a href="https://instagram.com/thenicepark.rumpin" target="_blank" rel="noopener" class="text-npr text-decoration-none small fw-medium">
                                        <i class="bi bi-instagram me-1"></i>@thenicepark.rumpin
                                    </a>
                                    <a href="https://youtube.com/@TheNiceParkRumpin" target="_blank" rel="noopener" class="text-npr text-decoration-none small fw-medium">
                                        <i class="bi bi-youtube me-1 text-danger"></i>The Nice Park Rumpin
                                    </a>
                                </div>
                            </div>
                        </div>

                        {{-- Jam Operasional --}}
                        <div class="d-flex align-items-start gap-3 py-3 border-top">
                            <div class="rounded-3 bg-npr-soft text-npr d-flex align-items-center justify-content-center flex-shrink-0" style="width:44px;height:44px;">
                                <i class="bi bi-clock-fill fs-5"></i>
                            </div>
                            <div class="flex-grow-1 min-w-0">
                                <div class="fw-semibold mb-1">Jam Operasional</div>
                                <dl class="row small mb-0 g-0">
                                    <dt class="col-6 fw-normal text-muted">Senin – Jumat</dt>
                                    <dd class="col-6 mb-1 fw-medium text-end text-sm-start">08.00 – 17.00 WIB</dd>
                                    <dt class="col-6 fw-normal text-muted">Sabtu – Minggu &amp; Libur</dt>
                                    <dd class="col-6 mb-0 fw-medium text-end text-sm-start">07.00 – 18.00 WIB</dd>
                                </dl>
                            </div>
                        </div>

                    </div>

                    {{-- CTA WhatsApp (langsung berfungsi) --}}
                    <div class="pt-3 border-top mt-auto">

                    </div>
                </div>
            </div>
        </div>

        {{-- ===== RIGHT: Peta Lokasi ===== --}}
        <div class="col-lg-6">
            <div class="card card-npr border-0 shadow-sm h-100 overflow-hidden d-flex flex-column">

                <div class="card-body p-0 flex-grow-1" style="min-height: 360px;">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3963.4871!2d106.5300!3d-6.3734!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwMjInMjQuMiJTIDEwNsKwMzEnNDguMCJF!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid"
                        class="w-100 h-100"
                        style="border:0; display:block; min-height: 360px;"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Lokasi The Nice Park Rumpin"
                    ></iframe>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection