@extends('layouts.admin')

@section('title', 'Tambah Paket Sekolah — Admin')
@section('page-title', 'Tambah Paket Sekolah')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.school-packages.index') }}" class="text-decoration-none small text-npr fw-semibold">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Paket Sekolah
    </a>
</div>

<div class="card card-npr p-4" style="max-width: 780px;">
    <div class="border-bottom pb-3 mb-4">
        <h2 class="h6 fw-bold mb-1">Informasi Paket Edukasi Sekolah</h2>
        <p class="text-muted small mb-0">Atur tarif per peserta, batas minimal siswa, fasilitas, serta ketentuan kunjungan rombongan.</p>
    </div>

    <form method="POST" action="{{ route('admin.school-packages.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label fw-semibold small">Nama Paket</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: Paket Edukasi Alam & Satwa" class="form-control rounded-3 @error('name') is-invalid @enderror" required>
            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="row g-3 mb-3">
            <div class="col-md-6">
                <label for="price_per_student" class="form-label fw-semibold small">Harga per Peserta (Rp)</label>
                <div class="input-group">
                    <span class="input-group-text bg-light fw-semibold text-muted rounded-start-3">Rp</span>
                    <input type="number" id="price_per_student" name="price_per_student" value="{{ old('price_per_student') }}" min="1000" placeholder="45000" class="form-control rounded-end-3 @error('price_per_student') is-invalid @enderror" required>
                    @error('price_per_student')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="col-md-6">
                <label for="min_students" class="form-label fw-semibold small">Minimal Peserta</label>
                <input type="number" id="min_students" name="min_students" value="{{ old('min_students', 20) }}" min="1" class="form-control rounded-3 @error('min_students') is-invalid @enderror" required>
                @error('min_students')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label fw-semibold small">Deskripsi Paket</label>
            <textarea id="description" name="description" rows="3" placeholder="Jelaskan program edukasi dan kegiatan utama paket..." class="form-control rounded-3 @error('description') is-invalid @enderror" required>{{ old('description') }}</textarea>
            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="facilities" class="form-label fw-semibold small">Fasilitas <span class="text-muted fw-normal">(1 fasilitas per baris)</span></label>
            <textarea id="facilities" name="facilities" rows="4" placeholder="Pemandu edukasi&#10;Area bermain & taman&#10;Tiket masuk wahana" class="form-control rounded-3 @error('facilities') is-invalid @enderror" required>{{ old('facilities') }}</textarea>
            @error('facilities')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="terms" class="form-label fw-semibold small">Ketentuan Kunjungan <span class="text-muted fw-normal">(1 poin per baris)</span></label>
            <textarea id="terms" name="terms" rows="3" placeholder="Pengajuan minimal H-7 sebelum kunjungan&#10;Wajib didampingi guru pendamping" class="form-control rounded-3 @error('terms') is-invalid @enderror">{{ old('terms') }}</textarea>
            @error('terms')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="image" class="form-label fw-semibold small">Gambar Paket <span class="text-muted fw-normal">(Opsional)</span></label>
            <input type="file" id="image" name="image" accept="image/*" class="form-control rounded-3 @error('image') is-invalid @enderror">
            @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="p-3 rounded-3 bg-npr-soft mb-4">
            <div class="form-check form-switch mb-0">
                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" @checked(old('is_active', true))>
                <label class="form-check-label small fw-semibold text-dark" for="is_active">Aktifkan paket sekolah</label>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-npr px-4 py-2">
                <i class="bi bi-check2 me-1"></i> Simpan Paket
            </button>
            <a href="{{ route('admin.school-packages.index') }}" class="btn btn-light border rounded-3 px-4 py-2">Batal</a>
        </div>
    </form>
</div>
@endsection