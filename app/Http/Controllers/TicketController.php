<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function index(): View
    {
        $tickets = Ticket::query()
            ->active()
            ->withSum([
                'bookings as ordered_quantity' => fn (Builder $query) => $query->countsTowardTicketQuota(),
            ], 'quantity')
            ->orderBy('price')
            ->paginate(9);

        return view('tickets.index', compact('tickets'));
    }

    public function show(Ticket $ticket): View
    {
        abort_unless($ticket->is_active, 404);

        $ticket->setAttribute(
            'ordered_quantity',
            $ticket->bookings()->countsTowardTicketQuota()->sum('quantity')
        );

        return view('tickets.show', compact('ticket'));
    }
}
