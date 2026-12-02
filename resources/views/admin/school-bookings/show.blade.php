@extends('layouts.admin')

@section('title', 'Detail Pengajuan Sekolah — Admin')
@section('page-title', 'Tinjau Pengajuan Sekolah: ' . $booking->booking_code)

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.school-bookings.index') }}" class="btn btn-light border btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Pengajuan
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card card-npr p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
                <h2 class="h6 fw-bold mb-0">Informasi Sekolah &amp; Kunjungan</h2>
                <span class="badge rounded-pill px-3 py-2 {{ $booking->status_badge_class }}">{{ $booking->status_label }}</span>
            </div>

            <div class="row g-3 small">
                <div class="col-sm-6">
                    <div class="text-muted">Nama Sekolah</div>
                    <div class="fw-bold">{{ $booking->schoolDetail?->school_name ?? '-' }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="text-muted">Penanggung Jawab (PIC)</div>
                    <div class="fw-semibold">{{ $booking->schoolDetail?->pic_name ?? '-' }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="text-muted">Email PIC</div>
                    <div class="fw-semibold">{{ $booking->schoolDetail?->pic_email ?? '-' }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="text-muted">No. Telepon / WA</div>
                    <div class="fw-semibold">{{ $booking->schoolDetail?->pic_phone ?? '-' }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="text-muted">Paket Dipilih</div>
                    <div class="fw-semibold">{{ $booking->schoolPackage?->name ?? '-' }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="text-muted">Tanggal Kunjungan</div>
                    <div class="fw-bold text-npr">{{ $booking->visit_date->translatedFormat('d F Y') }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="text-muted">Jumlah Peserta</div>
                    <div class="fw-semibold">{{ $booking->quantity }} siswa</div>
                </div>
                <div class="col-sm-6">
                    <div class="text-muted">Total Estimasi Tagihan</div>
                    <div class="fw-bold text-npr fs-6">{{ $booking->formatted_total }}</div>
                </div>
                @if ($booking->notes)
                    <div class="col-12">
                        <div class="text-muted">Catatan Sekolah</div>
                        <div class="bg-light rounded p-2 mt-1">{{ $booking->notes }}</div>
                    </div>
                @endif
            </div>

            @if ($booking->admin_notes)
                <div class="alert alert-secondary mt-4 mb-0 small">
                    <div class="fw-bold mb-1">Catatan Peninjauan Admin:</div>
                    {{ $booking->admin_notes }}
                    @if ($booking->reviewed_at)
                        <div class="text-muted mt-1">Ditinjau pada {{ $booking->reviewed_at->format('d/m/Y H:i') }} oleh {{ $booking->reviewer?->name ?? 'Admin' }}</div>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <div class="col-lg-5">
        @if ($booking->status === \App\Models\Booking::STATUS_PENDING_REVIEW)
            <div class="card card-npr p-4 mb-4">
                <h2 class="h6 fw-bold mb-3 text-success"><i class="bi bi-check-circle me-1"></i> Setujui Pengajuan</h2>
                <form method="POST" action="{{ route('admin.school-bookings.approve', $booking) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Catatan Persetujuan <span class="text-muted fw-normal">(Opsional)</span></label>
                        <textarea name="admin_notes" rows="2" class="form-control form-control-sm" placeholder="Contoh: Jadwal disetujui, silakan lakukan pembayaran."></textarea>
                    </div>
                    <button type="submit" class="btn btn-npr w-100">
                        <i class="bi bi-check2-all me-1"></i> Setujui &amp; Buka Pembayaran
                    </button>
                </form>
            </div>

            <div class="card card-npr p-4 border-danger-subtle">
                <h2 class="h6 fw-bold mb-3 text-danger"><i class="bi bi-x-circle me-1"></i> Tolak Pengajuan</h2>
                <form method="POST" action="{{ route('admin.school-bookings.reject', $booking) }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Alasan Penolakan <span class="text-danger">*</span></label>
                        <textarea name="admin_notes" rows="3" class="form-control form-control-sm @error('admin_notes') is-invalid @enderror" required placeholder="Jelaskan alasan penolakan (misal: kuota tanggal penuh)"></textarea>
                        @error('admin_notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-outline-danger w-100">
                        <i class="bi bi-x-lg me-1"></i> Tolak Pengajuan
                    </button>
                </form>
            </div>
        @else
            <div class="card card-npr p-4">
                <h2 class="h6 fw-bold mb-2">Status Pembayaran &amp; Tiket</h2>
                <p class="small text-muted mb-3">
                    Pengajuan ini telah ditinjau. Anda dapat memantau detail transaksi pembayarannya di halaman detail pesanan.
                </p>
                <a href="{{ route('admin.bookings.show', $booking) }}" class="btn btn-outline-npr w-100 btn-sm">
                    Lihat Detail Pesanan &amp; Pembayaran
                </a>
            </div>
        @endif
    </div>
</div>
@endsection
