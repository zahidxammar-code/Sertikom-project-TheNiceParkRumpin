<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\ETicket;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class MidtransService
{
    public function serverKey(): string
    {
        return (string) config('services.midtrans.server_key', '');
    }

    public function clientKey(): string
    {
        return (string) config('services.midtrans.client_key', '');
    }

    public function isProduction(): bool
    {
        return (bool) config('services.midtrans.is_production', false);
    }

    public function snapApiUrl(): string
    {
        return $this->isProduction()
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';
    }

    public function snapJsUrl(): string
    {
        return $this->isProduction()
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }

    public function statusApiUrl(string $orderId): string
    {
        $base = $this->isProduction()
            ? 'https://api.midtrans.com/v2'
            : 'https://api.sandbox.midtrans.com/v2';

        return "{$base}/{$orderId}/status";
    }

    public function isConfigured(): bool
    {
        return $this->serverKey() !== '';
    }

    /**
     * Create a Snap transaction token using server-calculated booking total.
     *
     * @return array{token: string, redirect_url: string}
     */
    public function createSnapTransaction(Booking $booking, Payment $payment): array
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Konfigurasi MIDTRANS_SERVER_KEY belum diatur.');
        }

        $booking->loadMissing(['user', 'ticket', 'schoolPackage', 'schoolDetail']);

        $payload = [
            'transaction_details' => [
                'order_id' => $payment->midtrans_order_id,
                'gross_amount' => (int) $booking->total_amount,
            ],
            'item_details' => [
                [
                    'id' => $booking->isSchool()
                        ? 'SCH-'.$booking->school_package_id
                        : 'TKT-'.$booking->ticket_id,
                    'price' => (int) $booking->unit_price,
                    'quantity' => (int) $booking->quantity,
                    'name' => Str::limit($booking->item_name, 48, ''),
                ],
            ],
            'customer_details' => [
                'first_name' => $booking->user->name,
                'email' => $booking->user->email,
                'phone' => $booking->schoolDetail?->pic_phone ?? $booking->user->phone ?? '',
            ],
            'callbacks' => [
                'finish' => route('bookings.show', $booking),
            ],
        ];

        $response = Http::withBasicAuth($this->serverKey(), '')
            ->acceptJson()
            ->post($this->snapApiUrl(), $payload);

        if ($response->failed()) {
            $message = $response->json('error_messages.0')
                ?? $response->json('status_message')
                ?? 'Gagal menghubungi server Midtrans.';

            throw new RuntimeException("Midtrans Snap error: {$message}");
        }

        $data = $response->json();

        return [
            'token' => (string) ($data['token'] ?? ''),
            'redirect_url' => (string) ($data['redirect_url'] ?? ''),
        ];
    }

    /**
     * Fetch authoritative transaction status directly from Midtrans server.
     *
     * @return array<string, mixed>
     */
    public function getTransactionStatus(string $midtransOrderId): array
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Konfigurasi MIDTRANS_SERVER_KEY belum diatur.');
        }

        $response = Http::withBasicAuth($this->serverKey(), '')
            ->acceptJson()
            ->get($this->statusApiUrl($midtransOrderId));

        if ($response->failed()) {
            $message = $response->json('status_message') ?? 'Gagal memeriksa status transaksi di Midtrans.';
            throw new RuntimeException($message);
        }

        return $response->json() ?? [];
    }

    /**
     * Verify Midtrans webhook signature_key.
     */
    public function verifySignature(array $payload): bool
    {
        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');

        if ($orderId === '' || $statusCode === '' || $grossAmount === '' || $signatureKey === '') {
            return false;
        }

        $expected = hash('sha512', $orderId.$statusCode.$grossAmount.$this->serverKey());

        return hash_equals($expected, $signatureKey);
    }

    /**
     * Idempotently update Payment, Booking, and issue E-Ticket when verified paid.
     *
     * @param  array<string, mixed>  $statusPayload
     */
    public function syncPaymentStatus(Payment $payment, array $statusPayload): Payment
    {
        return DB::transaction(function () use ($payment, $statusPayload): Payment {
            /** @var Payment $lockedPayment */
            $lockedPayment = Payment::query()
                ->whereKey($payment->id)
                ->lockForUpdate()
                ->firstOrFail();

            /** @var Booking $booking */
            $booking = Booking::query()
                ->whereKey($lockedPayment->booking_id)
                ->lockForUpdate()
                ->firstOrFail();

            $incomingGross = isset($statusPayload['gross_amount'])
                ? (int) round((float) $statusPayload['gross_amount'])
                : $lockedPayment->gross_amount;

            if ($incomingGross !== (int) $lockedPayment->gross_amount) {
                throw new RuntimeException('Nominal transaksi Midtrans tidak sesuai dengan tagihan.');
            }

            // Do not regress an already verified paid payment
            if ($lockedPayment->isVerifiedPaid() && $booking->isPaid()) {
                return $lockedPayment;
            }

            $transactionStatus = (string) ($statusPayload['transaction_status'] ?? $lockedPayment->transaction_status);
            $fraudStatus = $statusPayload['fraud_status'] ?? $lockedPayment->fraud_status;

            $lockedPayment->update([
                'transaction_id' => $statusPayload['transaction_id'] ?? $lockedPayment->transaction_id,
                'payment_type' => $statusPayload['payment_type'] ?? $lockedPayment->payment_type,
                'transaction_status' => $transactionStatus,
                'fraud_status' => $fraudStatus,
                'raw_response' => $statusPayload,
                'paid_at' => $this->isSuccessStatus($transactionStatus, $fraudStatus)
                    ? ($lockedPayment->paid_at ?? now())
                    : $lockedPayment->paid_at,
            ]);

            if ($this->isSuccessStatus($transactionStatus, $fraudStatus)) {
                $booking->update(['status' => Booking::STATUS_PAID]);

                ETicket::firstOrCreate(
                    ['booking_id' => $booking->id],
                    [
                        'ticket_code' => ETicket::generateTicketCode(),
                        'qr_token' => Str::random(40),
                        'status' => ETicket::STATUS_VALID,
                        'issued_at' => now(),
                    ]
                );
            } elseif (in_array($transactionStatus, [Payment::STATUS_CANCEL, Payment::STATUS_DENY, Payment::STATUS_EXPIRE], true)) {
                // Keep booking in waiting_payment so customer can retry creating a new payment,
                // unless admin/system explicitly cancelled it.
                if ($booking->status === Booking::STATUS_WAITING_PAYMENT) {
                    // Payment failed/expired, booking remains waiting_payment for retry
                }
            }

            return $lockedPayment->fresh(['booking.eTicket']);
        });
    }

    private function isSuccessStatus(string $transactionStatus, ?string $fraudStatus): bool
    {
        if ($transactionStatus === Payment::STATUS_SETTLEMENT) {
            return true;
        }

        if ($transactionStatus === Payment::STATUS_CAPTURE) {
            return in_array($fraudStatus, [null, 'accept'], true);
        }

        return false;
    }
}
