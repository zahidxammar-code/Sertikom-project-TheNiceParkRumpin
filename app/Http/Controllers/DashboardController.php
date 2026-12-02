<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        $baseQuery = Booking::query()->where('user_id', $user->id);

        $stats = [
            'total' => (clone $baseQuery)->count(),
            'pending_review' => (clone $baseQuery)->where('status', Booking::STATUS_PENDING_REVIEW)->count(),
            'waiting_payment' => (clone $baseQuery)->where('status', Booking::STATUS_WAITING_PAYMENT)->count(),
            'paid' => (clone $baseQuery)->where('status', Booking::STATUS_PAID)->count(),
        ];

        $recentBookings = Booking::query()
            ->with(['ticket', 'schoolPackage', 'schoolDetail', 'latestPayment', 'eTicket'])
            ->where('user_id', $user->id)
            ->latest()
            ->take(5)
            ->get();

        return view('customer.dashboard', compact('stats', 'recentBookings'));
    }
}
