@extends('layouts.public')

@section('title', 'Dashboard Pelanggan — The Nice Park Rumpin')

@section('content')
<div class="container py-4 py-lg-5">
    @include('partials.flash')

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Halo, {{ auth()->user()->name }}</h1>
            <p class="text-muted mb-0">Ringkasan pesanan tiket wisata dan pengajuan kunjungan sekolah Anda.</p>
        </div>

    </div>

    <!-- Summary Cards -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="card card-npr p-3 h-100">
                <small class="text-muted">Total Pesanan</small>
                <div class="fs-3 fw-bold text-dark mt-1">{{ $stats['total'] }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card card-npr p-3 h-100">
                <small class="text-muted">Menunggu Persetujuan</small>
                <div class="fs-3 fw-bold text-warning mt-1">{{ $stats['pending_review'] }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card card-npr p-3 h-100">
                <small class="text-muted">Menunggu Pembayaran</small>
                <div class="fs-3 fw-bold text-info mt-1">{{ $stats['waiting_payment'] }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="card card-npr p-3 h-100">
                <small class="text-muted">Pesanan Berhasil</small>
                <div class="fs-3 fw-bold text-success mt-1">{{ $stats['paid'] }}</div>
            </div>
        </div>
    </div>

    <!-- Recent Bookings -->
    <div class="card card-npr">
        <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
            <h2 class="h6 fw-bold mb-0">Pesanan Terbaru</h2>
            <a href="{{ route('bookings.index') }}" class="small text-npr fw-semibold text-decoration-none">
                Lihat Semua Riwayat <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-muted">
                    <tr>
                        <th class="ps-4">Kode Pesanan</th>
                        <th>Item / Paket</th>
                        <th>Tanggal Kunjungan</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentBookings as $booking)
                        <tr>
                            <td class="ps-4 fw-semibold">{{ $booking->booking_code }}</td>
                            <td>
                                <div class="fw-semibold">{{ $booking->item_name }}</div>
                                <small class="text-muted">
                                    {{ $booking->isSchool() ? 'Rombongan Sekolah (' . ($booking->schoolDetail?->school_name ?? '-') . ')' : 'Tiket Umum' }}
                                    &bull; {{ $booking->quantity }} {{ $booking->isSchool() ? 'peserta' : 'tiket' }}
                                </small>
                            </td>
                            <td>{{ $booking->visit_date->translatedFormat('d M Y') }}</td>
                            <td class="fw-semibold">{{ $booking->formatted_total }}</td>
                            <td>
                                <span class="badge rounded-pill {{ $booking->status_badge_class }}">
                                    {{ $booking->status_label }}
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('bookings.show', $booking) }}" class="btn btn-light btn-sm border">Detail</a>
                                    @if ($booking->canBePaid())
                                        <a href="{{ route('bookings.pay', $booking) }}" class="btn btn-npr btn-sm">Bayar Sekarang</a>
                                    @elseif ($booking->isPaid() && $booking->eTicket)
                                        <a href="{{ route('bookings.e-ticket', $booking) }}" class="btn btn-outline-npr btn-sm">E-Ticket</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                Anda belum memiliki pesanan. Yuk mulai pesan tiket wisata!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
