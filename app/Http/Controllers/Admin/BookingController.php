<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\ETicket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $type = $request->string('type')->toString();
        $visitDate = $request->string('visit_date')->toString();
        $search = trim($request->string('search')->toString());

        $bookings = Booking::query()
            ->with(['user', 'ticket', 'schoolPackage', 'schoolDetail', 'latestPayment', 'eTicket'])
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($type !== '', fn ($q) => $q->where('booking_type', $type))
            ->when($visitDate !== '', fn ($q) => $q->whereDate('visit_date', $visitDate))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($inner) use ($search) {
                    $inner->where('booking_code', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"))
                        ->orWhereHas('schoolDetail', fn ($s) => $s->where('school_name', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.bookings.index', compact('bookings', 'status', 'type', 'visitDate', 'search'));
    }

    public function show(Booking $booking): View
    {
        $booking->load(['user', 'ticket', 'schoolPackage', 'schoolDetail', 'payments', 'latestPayment', 'eTicket', 'reviewer']);

        return view('admin.bookings.show', compact('booking'));
    }

    public function markTicketUsed(Booking $booking): RedirectResponse
    {
        $eTicket = $booking->eTicket;

        if (! $booking->isPaid() || ! $eTicket) {
            return back()->with('error', 'E-Ticket belum diterbitkan untuk pesanan ini.');
        }

        if ($eTicket->status !== ETicket::STATUS_VALID) {
            return back()->with('error', 'E-Ticket tidak berstatus aktif.');
        }

        $eTicket->update([
            'status' => ETicket::STATUS_USED,
            'used_at' => now(),
        ]);

        return back()->with('success', 'E-Ticket berhasil ditandai sudah digunakan (check-in).');
    }
}
