@extends('layouts.public')

@section('title', $schoolPackage->name . ' — The Nice Park Rumpin')

@section('content')
<div class="container py-4 py-lg-5">
    @include('partials.flash')

    <a href="{{ route('school-packages.index') }}" class="btn btn-outline-secondary btn-sm mb-4">
        <i class="bi bi-arrow-left me-2"></i> Kembali ke Paket Sekolah
    </a>
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card card-npr overflow-hidden mb-4">
                @if ($schoolPackage->image_url)
                <img src="{{ $schoolPackage->image_url }}" alt="{{ $schoolPackage->name }}" class="w-100 object-fit-cover" style="max-height: 320px;">
                @else
                <div class="placeholder-visual-school" style="min-height: 240px;">
                    <i class="bi bi-mortarboard-fill display-4 mb-2"></i>
                    <span class="fw-semibold">Program Wisata Edukasi Sekolah</span>
                </div>
                @endif
                <div class="card-body p-4">
                    <div class="d-flex flex-wrap gap-2 mb-2">
                        <span class="badge bg-npr-soft text-npr">Paket Sekolah</span>
                        <span class="badge bg-light text-dark border">Min. {{ $schoolPackage->min_students }} Peserta</span>
                    </div>
                    <h1 class="h3 fw-bold mb-2">{{ $schoolPackage->name }}</h1>
                    <p class="fs-4 fw-bold text-npr mb-3">{{ $schoolPackage->formatted_price }} <small class="fs-6 text-muted fw-normal">/ peserta</small></p>
                    <p class="text-muted mb-4">{{ $schoolPackage->description }}</p>

                    <h2 class="h6 fw-bold mb-2"><i class="bi bi-stars text-npr me-1"></i> Fasilitas Termasuk</h2>
                    <ul class="list-unstyled small text-muted mb-4">
                        @foreach ($schoolPackage->facilities_list as $facility)
                        <li class="mb-1"><i class="bi bi-check-circle-fill text-npr me-2"></i>{{ $facility }}</li>
                        @endforeach
                    </ul>

                    @if ($schoolPackage->terms)
                    <div class="bg-light rounded-3 p-3 border">
                        <h2 class="h6 fw-bold mb-2"><i class="bi bi-info-circle text-npr me-1"></i> Ketentuan Kunjungan</h2>
                        <ul class="mb-0 small text-muted ps-3">
                            @foreach (explode("\n", $schoolPackage->terms) as $term)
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

        <div class="col-lg-6">
            <div class="card card-npr p-4">
                <h2 class="h5 fw-bold mb-1">Form Pengajuan Kunjungan Sekolah</h2>

                @auth
                @if (auth()->user()->isCustomer())
                <form method="POST" action="{{ route('school-bookings.store', $schoolPackage) }}">
                    @csrf

                    <div class="mb-3">
                        <label for="school_name" class="form-label fw-semibold small">Nama Sekolah / Instansi</label>
                        <input type="text" id="school_name" name="school_name" value="{{ old('school_name') }}"
                            class="form-control @error('school_name') is-invalid @enderror"
                            placeholder="Contoh: SDN Rumpin 01" required>
                        @error('school_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="pic_name" class="form-label fw-semibold small">Nama Penanggung Jawab</label>
                            <input type="text" id="pic_name" name="pic_name" value="{{ old('pic_name', auth()->user()->name) }}"
                                class="form-control @error('pic_name') is-invalid @enderror" required>
                            @error('pic_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="pic_phone" class="form-label fw-semibold small">Nomor Telepon / WA</label>
                            <input type="text" id="pic_phone" name="pic_phone" value="{{ old('pic_phone', auth()->user()->phone) }}"
                                class="form-control @error('pic_phone') is-invalid @enderror" placeholder="0812xxxxxxxx" required>
                            @error('pic_phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="pic_email" class="form-label fw-semibold small">Email Penanggung Jawab</label>
                        <input type="email" id="pic_email" name="pic_email" value="{{ old('pic_email', auth()->user()->email) }}"
                            class="form-control @error('pic_email') is-invalid @enderror" required>
                        @error('pic_email')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="visit_date" class="form-label fw-semibold small">Rencana Tanggal Kunjungan</label>
                            <input type="date" id="visit_date" name="visit_date"
                                value="{{ old('visit_date', now()->addDays(7)->toDateString()) }}"
                                min="{{ now()->toDateString() }}"
                                class="form-control @error('visit_date') is-invalid @enderror" required>
                            @error('visit_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="quantity" class="form-label fw-semibold small">Jumlah Peserta (Min. {{ $schoolPackage->min_students }})</label>
                            <input type="number" id="quantity" name="quantity"
                                value="{{ old('quantity', $schoolPackage->min_students) }}"
                                min="{{ $schoolPackage->min_students }}" max="2000"
                                class="form-control @error('quantity') is-invalid @enderror" required>
                            @error('quantity')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label fw-semibold small">Catatan Tambahan <span class="text-muted fw-normal">(Opsional)</span></label>
                        <textarea id="notes" name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror"
                            placeholder="Contoh: Kebutuhan parkir bus, alergi makanan, atau permintaan jadwal khusus">{{ old('notes') }}</textarea>
                        @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="bg-npr-soft rounded-3 p-3 mb-4">
                        <div class="d-flex justify-content-between small text-muted mb-1">
                            <span>Estimasi (<span id="schoolQty">{{ $schoolPackage->min_students }}</span> peserta)</span>
                            <span>{{ $schoolPackage->formatted_price }} / peserta</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center fw-bold">
                            <span>Estimasi Total Biaya</span>
                            <span class="fs-5 text-npr" id="schoolTotal">Rp {{ number_format($schoolPackage->min_students * $schoolPackage->price_per_student, 0, ',', '.') }}</span>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-npr w-100 py-2">
                        <i class="bi bi-send-check me-2"></i>Kirim Pengajuan Kunjungan
                    </button>
                </form>
                @else
                <div class="alert alert-warning small mb-0">
                    Anda sedang masuk sebagai <strong>Admin</strong>. Gunakan akun pelanggan untuk mengajukan paket sekolah.
                </div>
                @endif
                @else
                <div class="text-center py-4">

                    <div class="alert alert-warning text-center small mb-3" role="alert">
                        <strong>Perhatian!</strong> Silakan masuk atau daftar akun pelanggan terlebih dahulu untuk mengajukan kunjungan sekolah.
                    </div>

                </div>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const qtyInput = document.getElementById('quantity');
        const summaryQty = document.getElementById('schoolQty');
        const summaryTotal = document.getElementById('schoolTotal');
        const unitPrice = {
            {
                (int) $schoolPackage - > price_per_student
            }
        };
        const minStudents = {
            {
                (int) $schoolPackage - > min_students
            }
        };

        if (qtyInput && summaryQty && summaryTotal) {
            const updateSummary = () => {
                const qty = Math.max(minStudents, parseInt(qtyInput.value || String(minStudents), 10));
                summaryQty.textContent = qty;
                summaryTotal.textContent = 'Rp ' + (qty * unitPrice).toLocaleString('id-ID');
            };
            qtyInput.addEventListener('input', updateSummary);
            updateSummary();
        }
    });
</script>
@endpush