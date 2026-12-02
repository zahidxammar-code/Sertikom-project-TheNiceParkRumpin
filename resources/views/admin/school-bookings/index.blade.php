@extends('layouts.admin')

@section('title', 'Pengajuan Sekolah — Admin')
@section('page-title', 'Pengajuan Kunjungan Sekolah')

@section('content')
<div class="card card-npr p-3 mb-4">
    <form method="GET" action="{{ route('admin.school-bookings.index') }}" class="row g-2 align-items-end">
        <div class="col-md-5">
            <label class="form-label small fw-semibold">Cari Sekolah / Kode / PIC</label>
            <input type="text" name="search" value="{{ $search }}" class="form-control form-control-sm" placeholder="Nama sekolah, kode SCH-..., atau PIC">
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua Status</option>
                <option value="pending_review" @selected($status === 'pending_review')>Menunggu Persetujuan</option>
                <option value="waiting_payment" @selected($status === 'waiting_payment')>Disetujui (Menunggu Bayar)</option>
                <option value="paid" @selected($status === 'paid')>Lunas / Terverifikasi</option>
                <option value="rejected" @selected($status === 'rejected')>Ditolak</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-npr btn-sm px-3">Filter</button>
            <a href="{{ route('admin.school-bookings.index') }}" class="btn btn-light border btn-sm px-3">Reset</a>
        </div>
    </form>
</div>

<div class="card card-npr">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light text-muted">
                <tr>
                    <th class="ps-4">Kode</th>
                    <th>Sekolah &amp; PIC</th>
                    <th>Paket</th>
                    <th>Tgl Kunjungan</th>
                    <th>Peserta &amp; Total</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($bookings as $booking)
                    <tr>
                        <td class="ps-4 fw-semibold">{{ $booking->booking_code }}</td>
                        <td>
                            <div class="fw-bold">{{ $booking->schoolDetail?->school_name ?? '-' }}</div>
                            <div class="text-muted">{{ $booking->schoolDetail?->pic_name }} ({{ $booking->schoolDetail?->pic_phone }})</div>
                        </td>
                        <td>{{ $booking->schoolPackage?->name ?? '-' }}</td>
                        <td>{{ $booking->visit_date->translatedFormat('d M Y') }}</td>
                        <td>
                            <div>{{ $booking->quantity }} siswa</div>
                            <div class="fw-semibold text-npr">{{ $booking->formatted_total }}</div>
                        </td>
                        <td><span class="badge rounded-pill {{ $booking->status_badge_class }}">{{ $booking->status_label }}</span></td>
                        <td class="text-end pe-4">
                            <a href="{{ route('admin.school-bookings.show', $booking) }}" class="btn btn-npr btn-sm">Tinjau / Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center py-4 text-muted">Tidak ada pengajuan sekolah ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $bookings->links() }}</div>
@endsection
