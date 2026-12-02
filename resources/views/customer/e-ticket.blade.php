@extends('layouts.public')

@section('title', 'E-Ticket ' . $booking->eTicket->ticket_code . ' — The Nice Park Rumpin')

@section('content')
<div class="container py-4 py-lg-5">
    <div class="d-flex justify-content-between align-items-center mb-4 no-print">
        <a href="{{ route('bookings.show', $booking) }}" class="btn btn-light border btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Detail Pesanan
        </a>
        <button type="button" onclick="window.print()" class="btn btn-npr btn-sm px-3">
            <i class="bi bi-printer me-1"></i> Cetak / Simpan PDF
        </button>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card card-npr e-ticket-card overflow-hidden">
                <div class="bg-npr text-white p-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
                    <div>
                        <div class="small text-white-50 text-uppercase fw-semibold">E-Ticket Resmi</div>
                        <h1 class="h4 fw-bold mb-0"><i class="bi bi-tree-fill me-2"></i>The Nice Park Rumpin</h1>
                    </div>
                    <div class="text-md-end">
                        <div class="small text-white-50">Kode E-Ticket</div>
                        <div class="fs-5 fw-bold font-monospace">{{ $booking->eTicket->ticket_code }}</div>
                    </div>
                </div>

                <div class="card-body p-4 p-md-5">
                    <div class="row g-4 align-items-center">
                        <div class="col-md-8">
                            <div class="row g-3 small">
                                <div class="col-sm-6">
                                    <div class="text-muted">Kode Pemesanan</div>
                                    <div class="fw-bold">{{ $booking->booking_code }}</div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="text-muted">Nama Pengunjung / Pemesan</div>
                                    <div class="fw-bold">{{ $booking->user->name }}</div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="text-muted">Tiket / Paket</div>
                                    <div class="fw-bold">{{ $booking->item_name }}</div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="text-muted">Tanggal Kunjungan</div>
                                    <div class="fw-bold text-npr">{{ $booking->visit_date->translatedFormat('d F Y') }}</div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="text-muted">Jumlah</div>
                                    <div class="fw-bold">{{ $booking->quantity }} {{ $booking->isSchool() ? 'Peserta' : 'Tiket' }}</div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="text-muted">Status Pembayaran</div>
                                    <div><span class="badge bg-success-subtle text-success-emphasis">Lunas / Terverifikasi</span></div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="text-muted">Status Tiket</div>
                                    <div>
                                        <span class="badge {{ $booking->eTicket->status === 'valid' ? 'bg-npr-soft text-npr' : 'bg-secondary-subtle text-secondary-emphasis' }}">
                                            {{ $booking->eTicket->status_label }}
                                        </span>
                                    </div>
                                </div>
                                @if ($booking->isSchool() && $booking->schoolDetail)
                                    <div class="col-sm-6">
                                        <div class="text-muted">Asal Sekolah</div>
                                        <div class="fw-bold">{{ $booking->schoolDetail->school_name }}</div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="col-md-4 text-center">
                            <div class="border rounded-4 p-3 bg-light d-inline-block">
                                <div id="eticket-qrcode" class="d-flex justify-content-center mb-2"></div>
                                <small class="text-muted d-block font-monospace" style="font-size: 0.72rem;">
                                    {{ $booking->eTicket->ticket_code }}
                                </small>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="small text-muted">
                        <div class="fw-semibold text-dark mb-1"><i class="bi bi-geo-alt-fill text-npr me-1"></i> Informasi Kunjungan</div>
                        <ul class="mb-0 ps-3">
                            <li>Tunjukkan E-Ticket ini (cetak atau layar ponsel) kepada petugas di pintu masuk utama The Nice Park Rumpin.</li>
                            <li>QR Code digunakan sebagai identitas referensi validasi tiket di loket masuk.</li>
                            <li>Jam operasional wisata: Setiap hari pukul 08.00 – 17.00 WIB.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('eticket-qrcode');
    if (container && typeof QRCode !== 'undefined') {
        new QRCode(container, {
            text: @json($booking->eTicket->ticket_code . '|' . $booking->eTicket->qr_token),
            width: 140,
            height: 140,
            colorDark: '#134e2a',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.M
        });
    }
});
</script>
@endpush
