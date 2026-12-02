<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'total_bookings' => Booking::query()->count(),
            'paid_bookings' => Booking::query()->where('status', Booking::STATUS_PAID)->count(),
            'total_revenue' => (int) Booking::query()->where('status', Booking::STATUS_PAID)->sum('total_amount'),
            'waiting_payment' => Booking::query()->where('status', Booking::STATUS_WAITING_PAYMENT)->count(),
            'total_school_requests' => Booking::query()->where('booking_type', Booking::TYPE_SCHOOL)->count(),
            'pending_school_reviews' => Booking::query()
                ->where('booking_type', Booking::TYPE_SCHOOL)
                ->where('status', Booking::STATUS_PENDING_REVIEW)
                ->count(),
        ];

        $recentBookings = Booking::query()
            ->with(['user', 'ticket', 'schoolPackage', 'schoolDetail', 'latestPayment'])
            ->latest()
            ->take(5)
            ->get();

        $pendingSchoolBookings = Booking::query()
            ->with(['user', 'schoolPackage', 'schoolDetail'])
            ->where('booking_type', Booking::TYPE_SCHOOL)
            ->where('status', Booking::STATUS_PENDING_REVIEW)
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentBookings', 'pendingSchoolBookings'));
    }
}
