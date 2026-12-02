<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Payment;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Throwable;

class PaymentController extends Controller
{
    public function pay(Booking $booking, MidtransService $midtrans): View|RedirectResponse
    {
        Gate::authorize('pay', $booking);

        $booking->load(['user', 'ticket', 'schoolPackage', 'schoolDetail', 'latestPayment']);

        $payment = $booking->latestPayment;

        // Reuse existing pending payment if it already has a snap token
        if (! $payment || $payment->transaction_status !== Payment::STATUS_PENDING || ! $payment->snap_token) {
            $attempt = $booking->payments()->count() + 1;
            $orderId = $booking->booking_code.'-P'.$attempt;

            $payment = Payment::create([
                'booking_id' => $booking->id,
                'midtrans_order_id' => $orderId,
                'gross_amount' => (int) $booking->total_amount,
                'transaction_status' => Payment::STATUS_PENDING,
            ]);

            try {
                $snap = $midtrans->createSnapTransaction($booking, $payment);
                $payment->update([
                    'snap_token' => $snap['token'],
                    'snap_redirect_url' => $snap['redirect_url'],
                ]);
            } catch (Throwable $e) {
                $payment->update([
                    'transaction_status' => Payment::STATUS_CANCEL,
                    'raw_response' => ['error' => $e->getMessage()],
                ]);
                report($e);

                return redirect()
                    ->route('bookings.show', $booking)
                    ->with('error', 'Pembayaran belum dapat disiapkan. Silakan coba kembali beberapa saat lagi.');
            }
        }

        if ($payment->snap_redirect_url) {
            return redirect()->away($payment->snap_redirect_url);
        }

        return view('customer.bookings.payment', [
            'booking' => $booking,
            'payment' => $payment,
            'snapJsUrl' => $midtrans->snapJsUrl(),
            'clientKey' => $midtrans->clientKey(),
        ]);
    }

    public function checkStatus(Booking $booking, MidtransService $midtrans): RedirectResponse
    {
        Gate::authorize('view', $booking);

        $payment = $booking->latestPayment;
        if (! $payment) {
            return redirect()
                ->route('bookings.show', $booking)
                ->with('error', 'Belum ada data transaksi pembayaran untuk pesanan ini.');
        }

        try {
            $statusPayload = $midtrans->getTransactionStatus($payment->midtrans_order_id);
            $updated = $midtrans->syncPaymentStatus($payment, $statusPayload);

            if ($updated->isVerifiedPaid()) {
                return redirect()
                    ->route('bookings.show', $booking);
            }

            if ($updated->isFinalFailed()) {
                $notificationKey = "payment_alert_seen.{$updated->id}.{$updated->transaction_status}";
                session()->put($notificationKey, true);

                return redirect()
                    ->route('bookings.show', $booking)
                    ->with('payment_alert', [
                        'icon' => 'error',
                        'title' => 'Pembayaran Tidak Berhasil',
                        'text' => $updated->failure_message,
                    ]);
            }

            if ($updated->transaction_status === Payment::STATUS_PENDING) {
                return redirect()
                    ->route('bookings.show', $booking)
                    ->with('payment_alert', [
                        'icon' => 'info',
                        'title' => 'Menunggu Pembayaran',
                        'text' => 'Pembayaran Anda masih menunggu konfirmasi. Halaman pesanan akan diperbarui setelah status terverifikasi.',
                    ]);
            }

            return redirect()
                ->route('bookings.show', $booking)
                ->with('payment_alert', [
                    'icon' => 'info',
                    'title' => 'Status Pembayaran Belum Terverifikasi',
                    'text' => 'Status pembayaran Anda belum dapat dipastikan. Silakan periksa kembali beberapa saat lagi.',
                ]);
        } catch (Throwable $e) {
            report($e);

            return redirect()
                ->route('bookings.show', $booking)
                ->with('error', 'Status pembayaran belum dapat diperiksa. Silakan coba kembali beberapa saat lagi.');
        }
    }

    public function notification(Request $request, MidtransService $midtrans): JsonResponse
    {
        $payload = $request->all();

        if (! $midtrans->verifySignature($payload)) {
            return response()->json(['message' => 'Signature tidak valid.'], 403);
        }

        $orderId = (string) ($payload['order_id'] ?? '');
        $payment = Payment::query()->where('midtrans_order_id', $orderId)->first();

        if (! $payment) {
            return response()->json(['message' => 'Transaksi tidak ditemukan.'], 404);
        }

        try {
            // Re-verify with Midtrans server when possible; fallback to signed webhook payload
            $authoritativePayload = $payload;
            try {
                $serverStatus = $midtrans->getTransactionStatus($orderId);
                if (! empty($serverStatus['transaction_status'])) {
                    $authoritativePayload = $serverStatus;
                }
            } catch (Throwable) {
                // Keep signed webhook payload if outbound status call fails
            }

            $midtrans->syncPaymentStatus($payment, $authoritativePayload);

            return response()->json(['message' => 'OK']);
        } catch (Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }
}
