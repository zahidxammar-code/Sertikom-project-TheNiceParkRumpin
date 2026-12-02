@extends('layouts.public')

@section('title', 'Katalog Tiket Wisata — The Nice Park Rumpin')

@section('content')
<div class="container py-4 py-lg-5">
    @include('partials.flash')

    <div class="mb-4">
        <span class="badge bg-npr-soft text-npr mb-2">Tiket Pengunjung Umum</span>
        <h1 class="h2 fw-bold mb-1">Katalog Tiket Wisata</h1>
        <p class="text-muted">Pilih jenis tiket sesuai rencana kunjungan Anda bersama keluarga dan teman.</p>
    </div>

    <div class="row g-4">
        @forelse ($tickets as $ticket)
            <div class="col-md-6 col-lg-4">
                <div class="card card-npr card-hover h-100 overflow-hidden">
                    @if ($ticket->image_url)
                        <img src="{{ $ticket->image_url }}" alt="{{ $ticket->name }}" class="card-img-top object-fit-cover" style="height: 210px;">
                    @else
                        <div class="placeholder-visual">
                            <i class="bi bi-ticket-perforated-fill fs-1 mb-2"></i>
                            <span class="small fw-semibold">The Nice Park Rumpin</span>
                        </div>
                    @endif
                    <div class="card-body d-flex flex-column p-4">
                        <h2 class="h5 fw-bold mb-2">{{ $ticket->name }}</h2>
                        <p class="text-muted small flex-grow-1">{{ $ticket->description }}</p>
                        <div class="small mb-3">
                            
                            <span class="fw-semibold"> TERJUAL -
                                {{ number_format($ticket->ordered_quantity, 0, ',', '.') }} /
                                {{ $ticket->max_tickets === null ? 'Tidak dibatasi' : number_format($ticket->max_tickets, 0, ',', '.') }} tiket
                            </span>
                        </div>

                        <div class="pt-3 border-top d-flex justify-content-between align-items-center">
                            <div>
                                <small class="text-muted d-block">Harga Tiket</small>
                                <span class="fs-5 fw-bold text-npr">{{ $ticket->formatted_price }}</span>
                            </div>
                            <div class="d-flex gap-2">
                                @if ($ticket->isSoldOut())
                                    <span class="badge bg-danger-subtle text-danger-emphasis align-self-center">Tiket Habis</span>
                                @else
                                    <a href="{{ route('tickets.show', $ticket) }}" class="btn btn-npr btn-sm px-3">
                                        Pesan Tiket
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card card-npr p-5 text-center">
                    <i class="bi bi-ticket-perforated fs-1 text-muted mb-2"></i>
                    <p class="text-muted mb-0">Belum ada tiket wisata yang tersedia saat ini.</p>
                </div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $tickets->links() }}
    </div>
</div>
@endsection
