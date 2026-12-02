<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Ticket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $type = $request->string('type')->toString();

        $bookings = Booking::query()
            ->with(['ticket', 'schoolPackage', 'schoolDetail', 'latestPayment', 'eTicket'])
            ->where('user_id', $request->user()->id)
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($type !== '', fn ($q) => $q->where('booking_type', $type))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('customer.bookings.index', compact('bookings', 'status', 'type'));
    }

    public function store(StoreBookingRequest $request, Ticket $ticket): RedirectResponse
    {
        $validated = $request->validated();
        $quantity = (int) $validated['quantity'];

        $booking = DB::transaction(function () use ($request, $ticket, $validated, $quantity): Booking {
            /** @var Ticket $lockedTicket */
            $lockedTicket = Ticket::query()
                ->whereKey($ticket->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $lockedTicket->is_active) {
                throw ValidationException::withMessages([
                    'ticket' => 'Tiket yang dipilih sedang tidak tersedia.',
                ]);
            }

            $orderedQuantity = (int) $lockedTicket->bookings()
                ->countsTowardTicketQuota()
                ->sum('quantity');
            $remainingQuantity = $lockedTicket->max_tickets === null
                ? null
                : max(0, $lockedTicket->max_tickets - $orderedQuantity);

            if ($remainingQuantity !== null && $quantity > $remainingQuantity) {
                $message = $remainingQuantity === 0
                    ? 'Tiket telah habis terjual.'
                    : "Sisa kuota tiket hanya {$remainingQuantity} tiket.";

                throw ValidationException::withMessages([
                    'quantity' => $message,
                ]);
            }

            // Server-side price calculation — never trust client totals
            $unitPrice = (int) $lockedTicket->price;
            $totalAmount = $unitPrice * $quantity;

            return Booking::create([
                'booking_code' => Booking::generateBookingCode(Booking::TYPE_GENERAL),
                'user_id' => $request->user()->id,
                'booking_type' => Booking::TYPE_GENERAL,
                'ticket_id' => $lockedTicket->id,
                'visit_date' => $validated['visit_date'],
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'total_amount' => $totalAmount,
                'status' => Booking::STATUS_WAITING_PAYMENT,
                'notes' => $validated['notes'] ?? null,
            ]);
        });

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', 'Pesanan berhasil dibuat. Silakan lanjutkan pembayaran.');
    }

    public function show(Booking $booking): View
    {
        Gate::authorize('view', $booking);

        $booking->load(['user', 'ticket', 'schoolPackage', 'schoolDetail', 'payments', 'latestPayment', 'eTicket', 'reviewer']);

        $notificationKey = "payment_alert_seen.success.{$booking->id}";
        if ($booking->isPaid() && $booking->eTicket) {
            if (! session()->has($notificationKey)) {
                session()->put($notificationKey, true);
                session()->now('payment_alert', [
                    'icon' => 'success',
                    'title' => 'Pembayaran Berhasil!',
                    'text' => 'Terima kasih! Pembayaran Anda telah berhasil. E-ticket Anda sekarang sudah tersedia.',
                    'eticketUrl' => route('bookings.e-ticket', $booking),
                ]);
            } elseif (data_get(session('payment_alert'), 'icon') === 'success') {
                session()->forget('payment_alert');
            }
        }

        return view('customer.bookings.show', compact('booking'));
    }

    public function paymentStatus(Booking $booking): JsonResponse
    {
        Gate::authorize('view', $booking);
        $booking->load(['latestPayment', 'eTicket']);

        if ($booking->isPaid() && $booking->eTicket) {
            $notificationKey = "payment_alert_seen.success.{$booking->id}";
            $shouldNotify = ! session()->has($notificationKey);

            if ($shouldNotify) {
                session()->put($notificationKey, true);
            }

            return response()->json([
                'state' => 'paid',
                'notification' => $shouldNotify ? [
                    'icon' => 'success',
                    'title' => 'Pembayaran Berhasil!',
                    'text' => 'Terima kasih! Pembayaran Anda telah berhasil. E-ticket Anda sekarang sudah tersedia.',
                    'eticketUrl' => route('bookings.e-ticket', $booking),
                ] : null,
            ]);
        }

        $payment = $booking->latestPayment;
        if ($payment && $payment->isFinalFailed()) {
            $notificationKey = "payment_alert_seen.{$payment->id}.{$payment->transaction_status}";
            $shouldNotify = ! session()->has($notificationKey);

            if ($shouldNotify) {
                session()->put($notificationKey, true);
            }

            return response()->json([
                'state' => 'failed',
                'notification' => $shouldNotify ? [
                    'icon' => 'error',
                    'title' => 'Pembayaran Tidak Berhasil',
                    'text' => $payment->failure_message,
                ] : null,
            ]);
        }

        return response()->json(['state' => 'pending', 'notification' => null]);
    }
}
