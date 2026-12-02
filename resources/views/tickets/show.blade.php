@extends('layouts.public')

@section('title', $ticket->name . ' — The Nice Park Rumpin')

@section('content')
<div class="container py-4 py-lg-5">
    @include('partials.flash')

    <a href="{{ route('tickets.index') }}" class="btn btn-outline-secondary btn-sm mb-4">
        <i class="bi bi-arrow-left me-2"></i> Kembali ke Tiket Wisata
    </a>

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card card-npr overflow-hidden mb-4">
                @if ($ticket->image_url)
                <img src="{{ $ticket->image_url }}" alt="{{ $ticket->name }}" class="w-100 object-fit-cover" style="max-height: 360px;">
                @else
                <div class="placeholder-visual" style="min-height: 280px;">
                    <i class="bi bi-tree-fill display-4 mb-2"></i>
                    <span class="fw-semibold">The Nice Park Rumpin</span>
                </div>
                @endif
                <div class="card-body p-4">
                    <span class="badge bg-npr-soft text-npr mb-2">Tiket Reguler</span>
                    <h1 class="h3 fw-bold mb-3">{{ $ticket->name }}</h1>
                    <p class="text-muted mb-4">{{ $ticket->description }}</p>

                    @if ($ticket->terms)
                    <div class="bg-light rounded-3 p-3 border">
                        <h2 class="h6 fw-bold mb-2"><i class="bi bi-info-circle text-npr me-1"></i> Ketentuan Tiket</h2>
                        <ul class="mb-0 small text-muted ps-3">
                            @foreach (explode("\n", $ticket->terms) as $term)
                            @if (trim($term) !== '')
                            <li class="mb-1">{{ trim($term) }}</li>
                            @endif
                            @endforeach
                        </ul>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card card-npr p-4 sticky-top" style="top: 90px;">
                <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
                    <span class="text-muted">Harga per Tiket</span>
                    <span class="h4 fw-bold text-npr mb-0">{{ $ticket->formatted_price }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom small">
                    <span class="text-muted">Terjual</span>
                    <span class="fw-semibold">
                        {{ number_format($ticket->ordered_quantity, 0, ',', '.') }} /
                        {{ $ticket->max_tickets === null ? 'Tidak dibatasi' : number_format($ticket->max_tickets, 0, ',', '.') }} tiket
                    </span>
                </div>

                @if ($ticket->isSoldOut())
                    <div class="alert alert-danger small mb-0">
                        Tiket telah habis terjual.
                    </div>
                @else
                @auth
                @if (auth()->user()->isCustomer())
                <form method="POST" action="{{ route('bookings.store', $ticket) }}">
                    @csrf

                    <div class="mb-3">
                        <label for="visit_date" class="form-label fw-semibold small">Tanggal Kunjungan</label>
                        <input type="date" id="visit_date" name="visit_date"
                            value="{{ old('visit_date', now()->addDay()->toDateString()) }}"
                            min="{{ now()->toDateString() }}"
                            class="form-control @error('visit_date') is-invalid @enderror" required>
                        @error('visit_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="quantity" class="form-label fw-semibold small">Jumlah Tiket</label>
                        <input type="number" id="quantity" name="quantity"
                            value="{{ old('quantity', 1) }}" min="1" max="{{ min(100, $ticket->remaining_quantity ?? 100) }}"
                            class="form-control @error('quantity') is-invalid @enderror" required>
                        @error('quantity')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label fw-semibold small">Catatan Tambahan <span class="text-muted fw-normal">(Opsional)</span></label>
                        <textarea id="notes" name="notes" rows="2" class="form-control @error('notes') is-invalid @enderror" placeholder="Contoh: Rencana datang pukul 09.00 WIB">{{ old('notes') }}</textarea>
                        @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="bg-npr-soft rounded-3 p-3 mb-4">
                        <div class="d-flex justify-content-between small text-muted mb-1">
                            <span>Ringkasan (<span id="summaryQty">1</span> tiket)</span>
                            <span>{{ $ticket->formatted_price }} / tiket</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center fw-bold">
                            <span>Estimasi Total</span>
                            <span class="fs-5 text-npr" id="summaryTotal">{{ $ticket->formatted_price }}</span>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-npr w-100 py-2">
                        <i class="bi bi-cart-check me-2"></i>Pesan Sekarang
                    </button>
                </form>
                @else
                <div class="alert alert-warning small mb-0">
                    Anda sedang masuk sebagai <strong>Admin</strong>. Gunakan akun pelanggan untuk melakukan pemesanan tiket.
                </div>
                @endif
                @else
                <div class="alert alert-warning text-center small mb-3" role="alert">
                    <strong>Perhatian!</strong> Silakan masuk atau daftar akun pelanggan terlebih dahulu untuk memesan tiket ini.
                </div>

                @endauth
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const qtyInput = document.getElementById('quantity');
        const summaryQty = document.getElementById('summaryQty');
        const summaryTotal = document.getElementById('summaryTotal');
        const unitPrice = @json((int) $ticket->price);

        if (qtyInput && summaryQty && summaryTotal) {
            const updateSummary = () => {
                const qty = Math.max(1, parseInt(qtyInput.value || '1', 10));
                summaryQty.textContent = qty;
                summaryTotal.textContent = 'Rp ' + (qty * unitPrice).toLocaleString('id-ID');
            };
            qtyInput.addEventListener('input', updateSummary);
            updateSummary();
        }
    });
</script>
@endpush