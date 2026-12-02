<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ETicketController extends Controller
{
    public function show(Booking $booking): View
    {
        Gate::authorize('viewETicket', $booking);

        $booking->load(['user', 'ticket', 'schoolPackage', 'schoolDetail', 'latestPayment', 'eTicket']);

        return view('customer.e-ticket', compact('booking'));
    }
}
