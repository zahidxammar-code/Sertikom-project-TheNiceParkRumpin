@extends('layouts.admin')

@section('title', 'Tambah Tiket — Admin')
@section('page-title', 'Tambah Tiket Baru')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.tickets.index') }}" class="text-decoration-none small text-npr fw-semibold">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Tiket
    </a>
</div>

<div class="card card-npr p-4" style="max-width: 780px;">
    <div class="border-bottom pb-3 mb-4">
        <h2 class="h6 fw-bold mb-1">Informasi Tiket Wisata</h2>
        <p class="text-muted small mb-0">Lengkapi detail harga, deskripsi, ketentuan kunjungan, serta status penjualan tiket.</p>
    </div>

    <form method="POST" action="{{ route('admin.tickets.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label fw-semibold small">Nama Tiket</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: Tiket Masuk Reguler" class="form-control rounded-3 @error('name') is-invalid @enderror" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="price" class="form-label fw-semibold small">Harga (Rp)</label>
            <div class="input-group">
                <span class="input-group-text bg-light fw-semibold text-muted rounded-start-3">Rp</span>
                <input type="number" id="price" name="price" value="{{ old('price') }}" min="1000" placeholder="25000" class="form-control rounded-end-3 @error('price') is-invalid @enderror" required>
                @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="max_tickets" class="form-label fw-semibold small">Maks Tiket</label>
            <input type="number" id="max_tickets" name="max_tickets" value="{{ old('max_tickets') }}" min="1" max="2147483647" class="form-control rounded-3 @error('max_tickets') is-invalid @enderror" required>
            @error('max_tickets')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label fw-semibold small">Deskripsi</label>
            <textarea id="description" name="description" rows="3" placeholder="Jelaskan fasilitas atau keunggulan tiket ini..." class="form-control rounded-3 @error('description') is-invalid @enderror" required>{{ old('description') }}</textarea>
            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="terms" class="form-label fw-semibold small">Ketentuan Tiket <span class="text-muted fw-normal">(1 poin per baris)</span></label>
            <textarea id="terms" name="terms" rows="3" placeholder="Tiket berlaku sesuai tanggal kunjungan&#10;Wajib menunjukkan e-ticket/QR saat masuk" class="form-control rounded-3 @error('terms') is-invalid @enderror">{{ old('terms') }}</textarea>
            @error('terms')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="image" class="form-label fw-semibold small">Gambar Tiket <span class="text-muted fw-normal">(Opsional, maks 2MB)</span></label>
            <input type="file" id="image" name="image" accept="image/*" class="form-control rounded-3 @error('image') is-invalid @enderror">
            @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="p-3 rounded-3 bg-npr-soft mb-4">
            <div class="form-check form-switch mb-0">
                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', true))>
                <label class="form-check-label small fw-semibold text-dark" for="is_active">Aktifkan tiket untuk dijual</label>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-npr px-4 py-2">
                <i class="bi bi-check2 me-1"></i> Simpan Tiket
            </button>
            <a href="{{ route('admin.tickets.index') }}" class="btn btn-light border rounded-3 px-4 py-2">Batal</a>
        </div>
    </form>
</div>
@endsection