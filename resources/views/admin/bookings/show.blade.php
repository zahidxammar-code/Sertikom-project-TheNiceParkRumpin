@extends('layouts.admin')

@section('title', 'Detail Pesanan ' . $booking->booking_code . ' — Admin')
@section('page-title', 'Detail Pesanan: ' . $booking->booking_code)

@section('content')
<div class="mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
    <a href="{{ route('admin.bookings.index') }}" class="btn btn-light border btn-sm rounded-3 px-3">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Pesanan
    </a>
    @if ($booking->isSchool() && $booking->status === \App\Models\Booking::STATUS_PENDING_REVIEW)
        <a href="{{ route('admin.school-bookings.show', $booking) }}" class="btn btn-npr btn-sm px-3">
            <i class="bi bi-building-check me-1"></i> Tinjau Pengajuan Sekolah
        </a>
    @endif
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card card-npr p-4 mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3 border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-info-circle-fill text-npr"></i>
                    <h2 class="h6 fw-bold mb-0">Informasi Pesanan &amp; Pelanggan</h2>
                </div>
                <span class="badge rounded-pill px-3 py-2 {{ $booking->status_badge_class }}">{{ $booking->status_label }}</span>
            </div>

            <div class="row g-3 small">
                <div class="col-sm-6">
                    <div class="text-muted">Nama Pelanggan</div>
                    <div class="fw-bold text-dark mt-0.5">{{ $booking->user->name }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="text-muted">Email Pelanggan</div>
                    <div class="fw-semibold text-dark mt-0.5">{{ $booking->user->email }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="text-muted">Item / Paket</div>
                    <div class="fw-semibold text-dark mt-0.5">{{ $booking->item_name }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="text-muted">Tanggal Kunjungan</div>
                    <div class="fw-bold text-npr mt-0.5">
                        <i class="bi bi-calendar-event me-1"></i>{{ $booking->visit_date->translatedFormat('d F Y') }}
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="text-muted">Jumlah</div>
                    <div class="fw-semibold text-dark mt-0.5">{{ $booking->quantity }} {{ $booking->isSchool() ? 'peserta' : 'tiket' }}</div>
                </div>
                <div class="col-sm-6">
                    <div class="text-muted">Total Tagihan</div>
                    <div class="fw-bold text-npr fs-6 mt-0.5">{{ $booking->formatted_total }}</div>
                </div>
            </div>

            @if ($booking->isSchool() && $booking->schoolDetail)
                <hr class="my-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-mortarboard-fill text-npr"></i>
                    <h3 class="h6 fw-bold mb-0">Detail Sekolah</h3>
                </div>
                <div class="row g-3 small p-3 rounded-3 bg-npr-soft mx-0">
                    <div class="col-sm-6">
                        <div class="text-muted">Sekolah</div>
                        <div class="fw-bold text-dark mt-0.5">{{ $booking->schoolDetail->school_name }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted">PIC</div>
                        <div class="fw-semibold text-dark mt-0.5">{{ $booking->schoolDetail->pic_name }} ({{ $booking->schoolDetail->pic_phone }})</div>
                    </div>
                </div>
            @endif
        </div>

        <div class="card card-npr p-4">
            <div class="d-flex align-items-center gap-2 mb-3">
                <i class="bi bi-credit-card-2-front text-npr"></i>
                <h2 class="h6 fw-bold mb-0">Log Transaksi Pembayaran</h2>
            </div>
            @if ($booking->payments->isEmpty())
                <div class="p-3 rounded-3 bg-light text-muted small text-center">Belum ada transaksi pembayaran.</div>
            @else
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0 small">
                        <thead>
                            <tr>
                                <th>ID Transaksi</th>
                                <th>Metode</th>
                                <th>Nominal</th>
                                <th>Status</th>
                                <th>Paid At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($booking->payments as $payment)
                                <tr>
                                    <td class="fw-semibold text-dark text-nowrap">{{ $payment->midtrans_order_id }}</td>
                                    <td class="text-nowrap">{{ $payment->payment_type ?? '-' }}</td>
                                    <td class="fw-semibold text-nowrap">Rp {{ number_format($payment->gross_amount, 0, ',', '.') }}</td>
                                    <td class="text-nowrap"><span class="badge rounded-pill {{ $payment->status_badge_class }}">{{ $payment->status_label }}</span></td>
                                    <td class="text-muted text-nowrap">{{ $payment->paid_at ? $payment->paid_at->format('d/m/Y H:i') : '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card card-npr p-4">
            <div class="d-flex align-items-center gap-2 mb-3">
                <i class="bi bi-qr-code-scan text-npr"></i>
                <h2 class="h6 fw-bold mb-0">Status E-Ticket</h2>
            </div>
            @if ($booking->eTicket)
                <div class="bg-npr-soft rounded-3 p-3 mb-3 small">
                    <div class="text-muted">Kode E-Ticket</div>
                    <div class="fw-bold font-monospace fs-6 text-npr mt-0.5">{{ $booking->eTicket->ticket_code }}</div>
                    <div class="mt-2 pt-2 border-top border-success border-opacity-25">
                        Status: <strong class="text-dark">{{ $booking->eTicket->status_label }}</strong>
                    </div>
                </div>

                @if ($booking->eTicket->status === \App\Models\ETicket::STATUS_VALID)
                    <form method="POST" action="{{ route('admin.bookings.check-in', $booking) }}">
                        @csrf
                        <button type="submit" class="btn btn-npr w-100 btn-sm py-2">
                            <i class="bi bi-check2-square me-1"></i> Tandai Sudah Check-In (Used)
                        </button>
                    </form>
                @endif
            @else
                <div class="p-3 rounded-3 bg-light text-muted small">
                    E-Ticket belum diterbitkan (menunggu pembayaran terverifikasi).
                </div>
            @endif
        </div>
    </div>
</div>
@endsection