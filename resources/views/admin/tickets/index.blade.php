@extends('layouts.admin')

@section('title', 'Kelola Tiket Wisata — Admin')
@section('page-title', 'Kelola Tiket Wisata')

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 mb-3">
    <p class="text-muted small mb-0">Atur daftar tiket umum, harga, ketentuan, dan status aktifnya.</p>
    <a href="{{ route('admin.tickets.create') }}" class="btn btn-npr btn-sm px-3 py-2 align-self-start align-self-sm-auto">
        <i class="bi bi-plus-lg me-1"></i> Tambah Tiket
    </a>
</div>

<div class="card card-npr overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Nama Tiket</th>
                    <th>Harga</th>
                    <th>Terpesan / Maks</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tickets as $ticket)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-bold text-dark">{{ $ticket->name }}</div>
                            <small class="text-muted d-block">{{ Str::limit($ticket->description, 70) }}</small>
                        </td>
                        <td class="fw-bold text-npr text-nowrap">{{ $ticket->formatted_price }}</td>
                        <td class="text-nowrap">
                            <span class="badge rounded-pill bg-npr-soft text-npr fw-semibold px-2.5 py-1">
                                {{ number_format($ticket->ordered_quantity, 0, ',', '.') }} /
                                {{ $ticket->max_tickets === null ? 'Tidak dibatasi' : number_format($ticket->max_tickets, 0, ',', '.') }} tiket
                            </span>
                        </td>
                        <td class="text-nowrap">
                            @if ($ticket->is_active)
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
                                <a href="{{ route('admin.tickets.edit', $ticket) }}" class="btn btn-light btn-sm border rounded-3 px-2.5">
                                    <i class="bi bi-pencil-square me-1"></i>Edit
                                </a>
                                <form method="POST" action="{{ route('admin.tickets.destroy', $ticket) }}" onsubmit="return confirm('Hapus tiket ini?');">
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
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-ticket-perforated fs-3 d-block mb-2 text-npr opacity-50"></i>
                            Belum ada data tiket.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $tickets->links() }}</div>
@endsection