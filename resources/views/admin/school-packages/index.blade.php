@extends('layouts.admin')

@section('title', 'Kelola Paket Sekolah — Admin')
@section('page-title', 'Kelola Paket Kunjungan Sekolah')

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
    <p class="text-muted small mb-0">Kelola paket wisata edukasi untuk rombongan sekolah.</p>
    <a href="{{ route('admin.school-packages.create') }}" class="btn btn-npr btn-sm px-3 py-2 align-self-start align-self-sm-auto">
        <i class="bi bi-plus-lg me-1"></i> Tambah Paket
    </a>
</div>

<div class="card card-npr overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Nama Paket</th>
                    <th>Harga / Peserta</th>
                    <th>Min. Peserta</th>
                    <th>Pengajuan</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($packages as $package)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold text-dark">{{ $package->name }}</div>
                            <small class="text-muted d-block">{{ Str::limit($package->description, 65) }}</small>
                        </td>
                        <td class="fw-bold text-npr text-nowrap">{{ $package->formatted_price }}</td>
                        <td class="text-nowrap">
                            <span class="badge rounded-pill bg-npr-soft text-npr fw-semibold px-2.5 py-1">
                                {{ $package->min_students }} siswa
                            </span>
                        </td>
                        <td class="text-nowrap fw-semibold text-dark">{{ $package->bookings_count }}</td>
                        <td class="text-nowrap">
                            @if ($package->is_active)
                                <span class="badge rounded-pill bg-success-subtle text-success-emphasis border border-success-subtle px-2.5 py-1">
                                    <i class="bi bi-check-circle-fill me-1" style="font-size: 0.7rem;"></i>Aktif
                                </span>
                            @else
                                <span class="badge rounded-pill bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle px-2.5 py-1">
                                    Nonaktif
                                </span>
                            @endif
                        </td>
                        <td class="text-end pe-4 text-nowrap">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('admin.school-packages.edit', $package) }}" class="btn btn-light btn-sm border rounded-3 px-2.5">
                                    <i class="bi bi-pencil-square me-1"></i>Edit
                                </a>
                                <form method="POST" action="{{ route('admin.school-packages.destroy', $package) }}" onsubmit="return confirm('Hapus paket sekolah ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-3 px-2.5">
                                        <i class="bi bi-trash3 me-1"></i>Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <i class="bi bi-mortarboard fs-3 d-block mb-2 text-npr opacity-50"></i>
                            Belum ada paket sekolah.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $packages->links() }}</div>
@endsection