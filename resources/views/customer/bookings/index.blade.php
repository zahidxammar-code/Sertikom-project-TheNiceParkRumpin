@extends('layouts.public')

@section('title', 'Riwayat Pesanan — The Nice Park Rumpin')

@section('content')
<div class="container py-4 py-lg-5">
    @include('partials.flash')

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 fw-bold mb-1">Riwayat Pesanan Saya</h1>
            <p class="text-muted mb-0">Pantau status pemesanan tiket, pengajuan sekolah, pembayaran, dan e-ticket Anda.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-light border btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Dashboard
        </a>
    </div>

    <div class="card card-npr p-3 mb-4">
        <form method="GET" action="{{ route('bookings.index') }}" class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Jenis Pesanan</label>
                <select name="type" class="form-select form-select-sm">
                    <option value="">Semua Jenis</option>
                    <option value="general" @selected($type === 'general')>Tiket Umum</option>
                    <option value="school" @selected($type === 'school')>Paket Sekolah</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Status</label>
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="pending_review" @selected($status === 'pending_review')>Menunggu Persetujuan</option>
                    <option value="waiting_payment" @selected($status === 'waiting_payment')>Menunggu Pembayaran</option>
                    <option value="paid" @selected($status === 'paid')>Lunas / Terverifikasi</option>
                    <option value="rejected" @selected($status === 'rejected')>Ditolak</option>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-npr btn-sm px-3">Filter</button>
                <a href="{{ route('bookings.index') }}" class="btn btn-light border btn-sm px-3">Reset</a>
            </div>
        </form>
    </div>

    <div class="card card-npr">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-muted">
                    <tr>
                        <th class="ps-4">Kode</th>
                        <th>Jenis &amp; Paket</th>
                        <th>Tanggal Kunjungan</th>
                        <th>Jumlah</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($bookings as $booking)
                        <tr>
                            <td class="ps-4 fw-semibold">{{ $booking->booking_code }}</td>
                            <td>
                                <div class="fw-semibold">{{ $booking->item_name }}</div>
                                @if ($booking->isSchool() && $booking->schoolDetail)
                                    <small class="text-muted">{{ $booking->schoolDetail->school_name }}</small>
                                @else
                                    <small class="text-muted">Tiket Umum</small>
                                @endif
                            </td>
                            <td>{{ $booking->visit_date->translatedFormat('d M Y') }}</td>
                            <td>{{ $booking->quantity }} {{ $booking->isSchool() ? 'peserta' : 'tiket' }}</td>
                            <td class="fw-semibold">{{ $booking->formatted_total }}</td>
                            <td>
                                <span class="badge rounded-pill {{ $booking->status_badge_class }}">{{ $booking->status_label }}</span>
                            </td>
                            <td class="text-end pe-4">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('bookings.show', $booking) }}" class="btn btn-light btn-sm border">Detail</a>
                                    @if ($booking->canBePaid())
                                        <a href="{{ route('bookings.pay', $booking) }}" class="btn btn-npr btn-sm">Bayar Sekarang</a>
                                    @endif
                                    @if ($booking->isPaid() && $booking->eTicket)
                                        <a href="{{ route('bookings.e-ticket', $booking) }}" class="btn btn-outline-npr btn-sm">E-Ticket</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">Tidak ada data pesanan ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $bookings->links() }}
    </div>
</div>
@endsection
