@extends('layouts.public')

@section('title', 'Detail Pesanan ' . $booking->booking_code . ' — The Nice Park Rumpin')

@section('content')
<div class="container py-4 py-lg-5">
    @include('partials.flash')

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <span class="text-muted small">Kode Pesanan</span>
            <h1 class="h3 fw-bold mb-0">{{ $booking->booking_code }}</h1>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('bookings.index') }}" class="btn btn-light border btn-sm">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
            @if ($booking->isPaid() && $booking->eTicket)
                <a href="{{ route('bookings.e-ticket', $booking) }}" class="btn btn-npr btn-sm">
                    <i class="bi bi-qr-code me-1"></i> Lihat E-Ticket
                </a>
            @endif
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card card-npr p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
                    <h2 class="h6 fw-bold mb-0">Informasi Pesanan</h2>
                    <span class="badge rounded-pill px-3 py-2 {{ $booking->status_badge_class }}">
                        {{ $booking->status_label }}
                    </span>
                </div>

                <div class="row g-3 small">
                    <div class="col-sm-6">
                        <div class="text-muted">Jenis Pemesanan</div>
                        <div class="fw-semibold">{{ $booking->isSchool() ? 'Paket Kunjungan Sekolah' : 'Tiket Wisata Umum' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted">Nama Tiket / Paket</div>
                        <div class="fw-semibold">{{ $booking->item_name }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted">Tanggal Kunjungan</div>
                        <div class="fw-semibold">{{ $booking->visit_date->translatedFormat('d F Y') }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted">Jumlah</div>
                        <div class="fw-semibold">{{ $booking->quantity }} {{ $booking->isSchool() ? 'peserta' : 'tiket' }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted">Harga Satuan</div>
                        <div class="fw-semibold">{{ $booking->formatted_unit_price }}</div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted">Total Pembayaran</div>
                        <div class="fw-bold text-npr fs-6">{{ $booking->formatted_total }}</div>
                    </div>
                    @if ($booking->notes)
                        <div class="col-12">
                            <div class="text-muted">Catatan Anda</div>
                            <div class="bg-light rounded p-2 mt-1">{{ $booking->notes }}</div>
                        </div>
                    @endif
                </div>

                @if ($booking->isSchool() && $booking->schoolDetail)
                    <hr class="my-4">
                    <h3 class="h6 fw-bold mb-3">Data Rombongan Sekolah</h3>
                    <div class="row g-3 small">
                        <div class="col-sm-6">
                            <div class="text-muted">Nama Sekolah</div>
                            <div class="fw-semibold">{{ $booking->schoolDetail->school_name }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-muted">Penanggung Jawab</div>
                            <div class="fw-semibold">{{ $booking->schoolDetail->pic_name }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-muted">Email PIC</div>
                            <div class="fw-semibold">{{ $booking->schoolDetail->pic_email }}</div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-muted">Telepon / WA PIC</div>
                            <div class="fw-semibold">{{ $booking->schoolDetail->pic_phone }}</div>
                        </div>
                    </div>
                @endif

                @if ($booking->admin_notes)
                    <div class="alert {{ $booking->status === 'rejected' ? 'alert-danger' : 'alert-info' }} mt-4 mb-0 small">
                        <div class="fw-bold mb-1">Catatan Admin:</div>
                        {{ $booking->admin_notes }}
                    </div>
                @endif
            </div>

            <!-- Payment History -->
            <div class="card card-npr p-4">
                <h2 class="h6 fw-bold mb-3">Riwayat Transaksi Pembayaran</h2>
                @if ($booking->payments->isEmpty())
                    <p class="text-muted small mb-0">Belum ada transaksi pembayaran untuk pesanan ini.</p>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th>Metode Pembayaran</th>
                                    <th>Nominal</th>
                                    <th>Status</th>
                                    <th>Waktu Bayar</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($booking->payments as $payment)
                                    <tr>
                                        <td>{{ $payment->payment_type ? strtoupper(str_replace('_', ' ', $payment->payment_type)) : '-' }}</td>
                                        <td>Rp {{ number_format($payment->gross_amount, 0, ',', '.') }}</td>
                                        <td><span class="badge {{ $payment->status_badge_class }}">{{ $payment->status_label }}</span></td>
                                        <td>{{ $payment->paid_at ? $payment->paid_at->format('d/m/Y H:i') : '-' }}</td>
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
                <h2 class="h6 fw-bold mb-3">Tindakan</h2>

                @if ($booking->status === \App\Models\Booking::STATUS_PENDING_REVIEW)
                    <div class="alert alert-warning small">
                        <i class="bi bi-hourglass-split me-1"></i>
                        Pengajuan kunjungan sekolah Anda sedang ditinjau oleh admin. Pembayaran akan dibuka setelah disetujui.
                    </div>
                @elseif ($booking->status === \App\Models\Booking::STATUS_REJECTED)
                    <div class="alert alert-danger small mb-0">
                        <i class="bi bi-x-circle me-1"></i>
                        Pengajuan kunjungan sekolah tidak dapat disetujui. Silakan periksa catatan admin atau buat pengajuan baru.
                    </div>
                @elseif ($booking->canBePaid())
                    <p class="small text-muted mb-3">
                        Silakan selesaikan pembayaran sebesar <strong>{{ $booking->formatted_total }}</strong>.
                    </p>
                    <a href="{{ route('bookings.pay', $booking) }}" class="btn btn-npr w-100 mb-2">
                        <i class="bi bi-credit-card me-2"></i>Bayar Sekarang
                    </a>

                    @if ($booking->latestPayment)
                        <form method="POST" action="{{ route('bookings.check-status', $booking) }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-npr w-100 btn-sm">
                                <i class="bi bi-arrow-clockwise me-1"></i>Periksa Status Pembayaran
                            </button>
                        </form>
                    @endif
                @elseif ($booking->isPaid())
                    <div class="alert alert-success small">
                        <i class="bi bi-check-circle-fill me-1"></i>
                        Pembayaran telah diverifikasi. E-Ticket Anda sudah siap digunakan!
                    </div>
                    @if ($booking->eTicket)
                        <a href="{{ route('bookings.e-ticket', $booking) }}" class="btn btn-npr w-100">
                            <i class="bi bi-qr-code me-2"></i>Buka &amp; Cetak E-Ticket
                        </a>
                    @endif
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@if (session('payment_alert') || ($booking->canBePaid() && $booking->latestPayment))
    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const initialNotification = @json(session('payment_alert'));
            const shouldPoll = @json($booking->canBePaid() && $booking->latestPayment !== null);
            const statusUrl = @json(route('bookings.payment-status', $booking));
            let pollTimer = null;
            let polling = false;

            const showNotification = function (notification) {
                if (typeof Swal === 'undefined') {
                    window.alert(notification.text);
                    return;
                }

                Swal.fire({
                    title: notification.title,
                    text: notification.text,
                    icon: notification.icon,
                    confirmButtonText: notification.eticketUrl ? 'Lihat E-Ticket' : 'Tutup',
                    showCancelButton: Boolean(notification.eticketUrl),
                    cancelButtonText: 'Lihat Pesanan',
                    reverseButtons: true,
                    confirmButtonColor: '#198754'
                }).then(function (result) {
                    if (result.isConfirmed && notification.eticketUrl) {
                        window.location.assign(notification.eticketUrl);
                    }
                });
            };

            if (initialNotification) {
                showNotification(initialNotification);
            }

            if (!shouldPoll) {
                return;
            }

            const pollPaymentStatus = async function () {
                if (polling) {
                    return;
                }

                polling = true;

                try {
                    const response = await fetch(statusUrl, {
                        headers: { 'Accept': 'application/json' },
                        credentials: 'same-origin'
                    });

                    if (!response.ok) {
                        throw new Error('Status pembayaran tidak dapat diperiksa.');
                    }

                    const result = await response.json();
                    if (result.state !== 'pending') {
                        window.clearInterval(pollTimer);
                        if (result.notification) {
                            showNotification(result.notification);
                        }
                    }
                } catch (error) {
                    window.clearInterval(pollTimer);
                    showNotification({
                        title: 'Status Pembayaran Belum Dapat Diperiksa',
                        text: 'Silakan muat ulang halaman atau periksa kembali status pesanan Anda.',
                        icon: 'info'
                    });
                } finally {
                    polling = false;
                }
            };

            pollPaymentStatus();
            pollTimer = window.setInterval(pollPaymentStatus, 5000);
        });
    </script>
    @endpush
@endif
