@extends('layouts.public')

@section('title', 'Pembayaran ' . $booking->booking_code . ' — The Nice Park Rumpin')

@section('content')
<div class="container py-4 py-lg-5">
    @include('partials.flash')

    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="card card-npr p-4 p-md-5">
                <div class="text-center mb-4">
                    <span class="badge bg-npr-soft text-npr px-3 py-2 rounded-pill mb-2">Pembayaran Online</span>
                    <h1 class="h4 fw-bold mb-1">Selesaikan Pembayaran</h1>
                    <p class="text-muted small mb-0">Kode Pesanan: <strong>{{ $booking->booking_code }}</strong></p>
                </div>

                <div class="bg-light rounded-3 p-3 mb-4 border">
                    <div class="d-flex justify-content-between small mb-2">
                        <span class="text-muted">Item</span>
                        <span class="fw-semibold">{{ $booking->item_name }}</span>
                    </div>
                    <div class="d-flex justify-content-between small mb-2">
                        <span class="text-muted">Tanggal Kunjungan</span>
                        <span class="fw-semibold">{{ $booking->visit_date->translatedFormat('d F Y') }}</span>
                    </div>
                    <div class="d-flex justify-content-between small mb-2">
                        <span class="text-muted">Jumlah</span>
                        <span class="fw-semibold">{{ $booking->quantity }} {{ $booking->isSchool() ? 'peserta' : 'tiket' }}</span>
                    </div>
                    <hr class="my-2">
                    <div class="d-flex justify-content-between align-items-center fw-bold">
                        <span>Total Tagihan</span>
                        <span class="fs-5 text-npr">{{ $booking->formatted_total }}</span>
                    </div>
                </div>

                <div class="d-grid gap-2 mb-3">
                    @if ($clientKey !== '' && $payment->snap_token)
                        <button type="button" id="pay-button" class="btn btn-npr py-2">
                            <i class="bi bi-shield-lock me-2"></i>Bayar Sekarang
                        </button>
                    @endif

                    @if ($payment->snap_redirect_url)
                        <a href="{{ $payment->snap_redirect_url }}" class="btn {{ $clientKey !== '' ? 'btn-outline-npr' : 'btn-npr' }} py-2">
                            <i class="bi bi-box-arrow-up-right me-2"></i>Lanjutkan Pembayaran
                        </a>
                    @endif

                    <form id="status-check-form" method="POST" action="{{ route('bookings.check-status', $booking) }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-secondary w-100 py-2">
                            <i class="bi bi-arrow-clockwise me-2"></i>Periksa Status Pembayaran
                        </button>
                    </form>
                </div>

                @if (! $payment->snap_redirect_url && ! ($clientKey !== '' && $payment->snap_token))
                    <div class="alert alert-info small mb-0">
                        <i class="bi bi-info-circle me-1"></i>
                        Pembayaran belum dapat dibuka saat ini. Silakan coba kembali atau hubungi pengelola.
                    </div>
                @endif

                <div class="text-center mt-4">
                    <a href="{{ route('bookings.show', $booking) }}" class="small text-muted text-decoration-none">
                        <i class="bi bi-arrow-left me-1"></i>Kembali ke Detail Pesanan
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@if ($clientKey !== '' && $payment->snap_token)
    @push('scripts')
    <script src="{{ $snapJsUrl }}" data-client-key="{{ $clientKey }}"></script>
    <script>
        document.getElementById('pay-button')?.addEventListener('click', function () {
            const checkStatusForm = document.getElementById('status-check-form');
            const checkStatus = function () {
                checkStatusForm?.requestSubmit();
            };

            window.snap.pay(@json($payment->snap_token), {
                onSuccess: checkStatus,
                onPending: checkStatus,
                onError: checkStatus,
                onClose: checkStatus
            });
        });
    </script>
    @endpush
@endif
