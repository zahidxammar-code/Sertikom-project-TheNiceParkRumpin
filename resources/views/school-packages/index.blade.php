@extends('layouts.public')

@section('title', 'Paket Kunjungan Sekolah — The Nice Park Rumpin')

@section('content')
<div class="container py-4 py-lg-5">
    @include('partials.flash')

    <div class="mb-4">
        <span class="badge bg-npr-soft text-npr mb-2">Wisata Edukasi &amp; Field Trip</span>
        <h1 class="h2 fw-bold mb-1">Katalog Paket Kunjungan Sekolah</h1>
        <p class="text-muted">Ajukan jadwal kunjungan rombongan sekolah Anda. Pembayaran dilakukan setelah pengajuan disetujui admin.</p>
    </div>

    <div class="row g-4">
        @forelse ($packages as $package)
            <div class="col-md-6 col-lg-4">
                <div class="card card-npr card-hover h-100 overflow-hidden">
                    @if ($package->image_url)
                        <img src="{{ $package->image_url }}" alt="{{ $package->name }}" class="card-img-top object-fit-cover" style="height: 210px;">
                    @else
                        <div class="placeholder-visual-school">
                            <i class="bi bi-mortarboard-fill fs-1 mb-2"></i>
                            <span class="small fw-semibold">Minimal {{ $package->min_students }} Siswa</span>
                        </div>
                    @endif
                    <div class="card-body d-flex flex-column p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-npr-soft text-npr">Min. {{ $package->min_students }} Peserta</span>
                        </div>
                        <h2 class="h5 fw-bold mb-2">{{ $package->name }}</h2>
                        <p class="text-muted small">{{ $package->description }}</p>

                        <ul class="list-unstyled small text-muted mb-4 flex-grow-1">
                            @foreach (array_slice($package->facilities_list, 0, 3) as $facility)
                                <li class="mb-1"><i class="bi bi-check-circle-fill text-npr me-1"></i> {{ $facility }}</li>
                            @endforeach
                        </ul>

                        <div class="pt-3 border-top d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted d-block">Harga / Peserta</small>
                                <span class="fs-5 fw-bold text-npr">{{ $package->formatted_price }}</span>
                            </div>
                            <a href="{{ route('school-packages.show', $package) }}" class="btn btn-npr btn-sm px-3">
                                Detail &amp; Ajukan
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card card-npr p-5 text-center">
                    <i class="bi bi-mortarboard fs-1 text-muted mb-2"></i>
                    <p class="text-muted mb-0">Belum ada paket kunjungan sekolah yang tersedia saat ini.</p>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $packages->links() }}
    </div>
</div>
@endsection
