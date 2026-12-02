@extends('layouts.admin')

@section('title', 'Edit Paket Sekolah — Admin')
@section('page-title', 'Edit Paket Sekolah: ' . $package->name)

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.school-packages.index') }}" class="text-decoration-none small text-npr fw-semibold">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Paket Sekolah
    </a>
</div>

<div class="card card-npr p-4" style="max-width: 780px;">
    <div class="border-bottom pb-3 mb-4">
        <h2 class="h6 fw-bold mb-1">Perbarui Paket Sekolah</h2>
        <p class="text-muted small mb-0">Ubah tarif per peserta, fasilitas, ketentuan, atau status paket <strong>{{ $package->name }}</strong>.</p>
    </div>

    <form method="POST" action="{{ route('admin.school-packages.update', $package) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label fw-semibold small">Nama Paket</label>
            <input type="text" id="name" name="name" value="{{ old('name', $package->name) }}" class="form-control rounded-3 @error('name') is-invalid @enderror" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="price_per_student" class="form-label fw-semibold small">Harga per Peserta (Rp)</label>
                <div class="input-group">
                    <span class="input-group-text bg-light fw-semibold text-muted rounded-start-3">Rp</span>
                    <input type="number" id="price_per_student" name="price_per_student" value="{{ old('price_per_student', $package->price_per_student) }}" min="1000" class="form-control rounded-end-3 @error('price_per_student') is-invalid @enderror" required>
                    @error('price_per_student')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="col-md-6">
                <label for="min_students" class="form-label fw-semibold small">Minimal Peserta</label>
                <input type="number" id="min_students" name="min_students" value="{{ old('min_students', $package->min_students) }}" min="1" class="form-control rounded-3 @error('min_students') is-invalid @enderror" required>
                @error('min_students')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label fw-semibold small">Deskripsi Paket</label>
            <textarea id="description" name="description" rows="3" class="form-control rounded-3 @error('description') is-invalid @enderror" required>{{ old('description', $package->description) }}</textarea>
            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="facilities" class="form-label fw-semibold small">Fasilitas <span class="text-muted fw-normal">(1 fasilitas per baris)</span></label>
            <textarea id="facilities" name="facilities" rows="4" class="form-control rounded-3 @error('facilities') is-invalid @enderror" required>{{ old('facilities', $package->facilities) }}</textarea>
            @error('facilities')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="terms" class="form-label fw-semibold small">Ketentuan Kunjungan <span class="text-muted fw-normal">(1 poin per baris)</span></label>
            <textarea id="terms" name="terms" rows="3" class="form-control rounded-3 @error('terms') is-invalid @enderror">{{ old('terms', $package->terms) }}</textarea>
            @error('terms')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="image" class="form-label fw-semibold small">Gambar Paket Baru <span class="text-muted fw-normal">(Opsional)</span></label>
            @if ($package->image_url)
                <div class="mb-2 p-2 border rounded-3 d-inline-block bg-light">
                    <img src="{{ $package->image_url }}" alt="{{ $package->name }}" class="rounded-2" style="height: 84px; object-fit: cover;">
                </div>
            @endif
            <input type="file" id="image" name="image" accept="image/*" class="form-control rounded-3 @error('image') is-invalid @enderror">
            @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="p-3 rounded-3 bg-npr-soft mb-4">
            <div class="form-check form-switch mb-0">
                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', $package->is_active))>
                <label class="form-check-label small fw-semibold text-dark" for="is_active">Paket sekolah aktif</label>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-npr px-4 py-2">
                <i class="bi bi-check2 me-1"></i> Perbarui Paket
            </button>
            <a href="{{ route('admin.school-packages.index') }}" class="btn btn-light border rounded-3 px-4 py-2">Batal</a>
        </div>
    </form>
</div>
@endsection