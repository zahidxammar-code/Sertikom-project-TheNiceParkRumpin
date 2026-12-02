@extends('layouts.admin')

@section('title', 'Semua Pesanan — Admin')
@section('page-title', 'Manajemen Semua Pesanan')

@section('content')
<div class="card card-npr p-3 p-md-4 mb-4">
    <div class="d-flex align-items-center gap-2 mb-3">
        <i class="bi bi-funnel text-npr"></i>
        <h2 class="h6 fw-bold mb-0">Filter &amp; Pencarian Pesanan</h2>
    </div>

    <form method="GET" action="{{ route('admin.bookings.index') }}" class="row g-2 g-md-3 align-items-end">
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Cari Kode / Pelanggan</label>
            <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm rounded-3" placeholder="NPR-... / Nama / Email">
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Jenis</label>
            <select name="type" class="form-select form-select-sm rounded-3">
                <option value="">Semua</option>
                <option value="general" @selected($type === 'general')>Tiket Umum</option>
                <option value="school" @selected($type === 'school')>Paket Sekolah</option>
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Status</label>
            <select name="status" class="form-select form-select-sm rounded-3">
                <option value="">Semua Status</option>
                <option value="pending_review" @selected($status === 'pending_review')>Menunggu Persetujuan</option>
                <option value="waiting_payment" @selected($status === 'waiting_payment')>Menunggu Pembayaran</option>
                <option value="paid" @selected($status === 'paid')>Lunas / Terverifikasi</option>
                <option value="rejected" @selected($status === 'rejected')>Ditolak</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Tanggal Kunjungan</label>
            <input type="date" name="visit_date" value="{{ $visitDate }}" class="form-control form-control-sm rounded-3">
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-npr btn-sm w-100 py-1.5">
                <i class="bi bi-search me-1"></i>Filter
            </button>
            <a href="{{ route('admin.bookings.index') }}" class="btn btn-light border btn-sm rounded-3 px-2.5">Reset</a>
        </div>
    </form>
</div>

<div class="card card-npr overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead>
                <tr>
                    <th class="ps-4">Kode</th>
                    <th>Pelanggan</th>
                    <th>Item / Paket</th>
                    <th>Tgl Kunjungan</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $booking)
                    <tr>
                        <td class="ps-4 fw-bold text-dark text-nowrap">{{ $booking->booking_code }}</td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $booking->user->name }}</div>
                            <div class="text-muted">{{ $booking->user->email }}</div>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $booking->item_name }}</div>
                            <div class="text-muted">
                                <span class="badge rounded-pill bg-npr-soft text-npr fw-semibold me-1">
                                    {{ $booking->isSchool() ? 'Sekolah' : 'Umum' }}
                                </span>
                                &bull; {{ $booking->quantity }}
                            </div>
                        </td>
                        <td class="text-nowrap">
                            <i class="bi bi-calendar3 text-npr me-1"></i>{{ $booking->visit_date->translatedFormat('d M Y') }}
                        </td>
                        <td class="fw-bold text-npr text-nowrap">{{ $booking->formatted_total }}</td>
                        <td class="text-nowrap">
                            <span class="badge rounded-pill {{ $booking->status_badge_class }}">{{ $booking->status_label }}</span>
                        </td>
                        <td class="text-end pe-4 text-nowrap">
                            <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-light btn-sm border rounded-3 px-2.5">
                                <i class="bi bi-eye me-1"></i>Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-receipt fs-3 d-block mb-2 text-npr opacity-50"></i>
                            Tidak ada pesanan ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $bookings->links() }}</div>
@endsection