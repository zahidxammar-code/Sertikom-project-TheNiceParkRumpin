<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    public function view(User $user, Booking $booking): bool
    {
        return $user->isAdmin() || $booking->user_id === $user->id;
    }

    public function pay(User $user, Booking $booking): bool
    {
        return $user->isCustomer()
            && $booking->user_id === $user->id
            && $booking->canBePaid();
    }

    public function viewETicket(User $user, Booking $booking): bool
    {
        return ($user->isAdmin() || $booking->user_id === $user->id)
            && $booking->isPaid()
            && $booking->eTicket !== null;
    }
}
