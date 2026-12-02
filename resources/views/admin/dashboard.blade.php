@extends('layouts.admin')

@section('title', 'Dashboard Admin — The Nice Park Rumpin')
@section('page-title', 'Dashboard Ringkasan')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-4">
        <div class="card card-npr stat-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center gap-3">
                <div>
                    <small class="text-muted fw-medium d-block">Total Semua Pesanan</small>
                    <div class="fs-3 fw-bold mt-1">{{ $stats['total_bookings'] }}</div>
                </div>
                <span class="rounded-3 bg-npr-soft text-npr p-3 flex-shrink-0">
                    <i class="bi bi-receipt fs-4"></i>
                </span>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-4">
        <div class="card card-npr stat-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center gap-3">
                <div>
                    <small class="text-muted fw-medium d-block">Total Pengajuan Sekolah</small>
                    <div class="fs-3 fw-bold mt-1">{{ $stats['total_school_requests'] }}</div>
                </div>
                <span class="rounded-3 bg-npr-soft text-npr p-3 flex-shrink-0">
                    <i class="bi bi-mortarboard fs-4"></i>
                </span>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-4">
        <div class="card card-npr stat-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center gap-3">
                <div>
                    <small class="text-muted fw-medium d-block">Total Pendapatan Terverifikasi</small>
                    <div class="fs-4 fw-bold text-npr mt-1">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</div>
                </div>
                <span class="rounded-3 bg-npr-soft text-npr p-3 flex-shrink-0">
                    <i class="bi bi-cash-stack fs-4"></i>
                </span>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-4">
        <div class="card card-npr stat-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center gap-3">
                <div>
                    <small class="text-muted fw-medium d-block">Transaksi Terverifikasi (Lunas)</small>
                    <div class="fs-3 fw-bold text-success mt-1">{{ $stats['paid_bookings'] }}</div>
                </div>
                <span class="rounded-3 bg-success-subtle text-success p-3 flex-shrink-0">
                    <i class="bi bi-check-circle fs-4"></i>
                </span>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-4">
        <div class="card card-npr stat-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center gap-3">
                <div>
                    <small class="text-muted fw-medium d-block">Menunggu Pembayaran</small>
                    <div class="fs-3 fw-bold text-info mt-1">{{ $stats['waiting_payment'] }}</div>
                </div>
                <span class="rounded-3 bg-info-subtle text-info p-3 flex-shrink-0">
                    <i class="bi bi-credit-card fs-4"></i>
                </span>
            </div>
        </div>
    </div>

    <div class="col-sm-6 col-xl-4">
        <div class="card card-npr stat-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center gap-3">
                <div>
                    <small class="text-muted fw-medium d-block">Pengajuan Menunggu Persetujuan</small>
                    <div class="fs-3 fw-bold text-warning mt-1">{{ $stats['pending_school_reviews'] }}</div>
                </div>
                <span class="rounded-3 bg-warning-subtle text-warning p-3 flex-shrink-0">
                    <i class="bi bi-hourglass-split fs-4"></i>
                </span>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card card-npr h-100 overflow-hidden">
            <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-clock-history text-npr"></i>
                    <h2 class="h6 fw-bold mb-0">Pesanan Terbaru</h2>
                </div>
                <a href="{{ route('admin.bookings.index') }}" class="small text-npr fw-semibold text-decoration-none">
                    Lihat Semua <i class="bi bi-arrow-right-short"></i>
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead>
                        <tr>
                            <th class="ps-4">Kode</th>
                            <th>Pelanggan</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th class="pe-4 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentBookings as $booking)
                        <tr>
                            <td class="ps-4 fw-semibold text-nowrap">{{ $booking->booking_code }}</td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $booking->user->name }}</div>
                                <div class="text-muted">{{ $booking->item_name }}</div>
                            </td>
                            <td class="fw-semibold text-nowrap">{{ $booking->formatted_total }}</td>
                            <td class="text-nowrap">
                                <span class="badge rounded-pill {{ $booking->status_badge_class }}">{{ $booking->status_label }}</span>
                            </td>
                            <td class="pe-4 text-end text-nowrap">
                                <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-light btn-sm border rounded-3 px-2 py-1">Detail</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">Belum ada pesanan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card card-npr h-100 overflow-hidden">
            <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-building-check text-npr"></i>
                    <h2 class="h6 fw-bold mb-0">Perlu Persetujuan Sekolah</h2>
                </div>
                <a href="{{ route('admin.school-bookings.index', ['status' => 'pending_review']) }}" class="small text-npr fw-semibold text-decoration-none">
                    Kelola <i class="bi bi-arrow-right-short"></i>
                </a>
            </div>
            <div class="list-group list-group-flush">
                @forelse ($pendingSchoolBookings as $schoolBooking)
                <div class="list-group-item px-4 py-3 border-light">
                    <div class="d-flex justify-content-between align-items-start gap-3">
                        <div>
                            <div class="fw-bold text-dark">{{ $schoolBooking->schoolDetail?->school_name ?? '-' }}</div>
                            <div class="small text-muted mt-0.5">
                                {{ $schoolBooking->schoolPackage?->name }} &bull; {{ $schoolBooking->quantity }} peserta
                            </div>
                            <div class="small text-muted mt-0.5">
                                <i class="bi bi-calendar-event me-1 text-npr"></i>Kunjungan: {{ $schoolBooking->visit_date->translatedFormat('d M Y') }}
                            </div>
                        </div>
                        <a href="{{ route('admin.school-bookings.show', $schoolBooking) }}" class="btn btn-npr btn-sm px-3 flex-shrink-0">Tinjau</a>
                    </div>
                </div>
                @empty
                <div class="p-5 text-center text-muted small">Tidak ada pengajuan sekolah yang menunggu persetujuan.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection