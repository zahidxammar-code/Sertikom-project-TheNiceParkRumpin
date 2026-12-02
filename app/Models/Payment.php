<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_SETTLEMENT = 'settlement';

    public const STATUS_CAPTURE = 'capture';

    public const STATUS_EXPIRE = 'expire';

    public const STATUS_CANCEL = 'cancel';

    public const STATUS_DENY = 'deny';

    protected $fillable = [
        'booking_id',
        'midtrans_order_id',
        'snap_token',
        'snap_redirect_url',
        'gross_amount',
        'payment_type',
        'transaction_id',
        'transaction_status',
        'fraud_status',
        'raw_response',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'gross_amount' => 'integer',
            'raw_response' => 'array',
            'paid_at' => 'datetime',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function isVerifiedPaid(): bool
    {
        if ($this->transaction_status === self::STATUS_SETTLEMENT) {
            return true;
        }

        if ($this->transaction_status === self::STATUS_CAPTURE) {
            return in_array($this->fraud_status, [null, 'accept'], true);
        }

        return false;
    }

    public function isFinalFailed(): bool
    {
        return in_array($this->transaction_status, [
            self::STATUS_EXPIRE,
            self::STATUS_CANCEL,
            self::STATUS_DENY,
        ], true);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->transaction_status) {
            self::STATUS_PENDING => 'Menunggu Pembayaran',
            self::STATUS_SETTLEMENT, self::STATUS_CAPTURE => 'Pembayaran Berhasil',
            self::STATUS_EXPIRE => 'Kedaluwarsa',
            self::STATUS_CANCEL => 'Dibatalkan',
            self::STATUS_DENY => 'Ditolak',
            default => ucfirst($this->transaction_status),
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->transaction_status) {
            self::STATUS_PENDING => 'bg-warning-subtle text-warning-emphasis',
            self::STATUS_SETTLEMENT, self::STATUS_CAPTURE => 'bg-success-subtle text-success-emphasis',
            self::STATUS_EXPIRE, self::STATUS_CANCEL, self::STATUS_DENY => 'bg-danger-subtle text-danger-emphasis',
            default => 'bg-secondary-subtle text-secondary-emphasis',
        };
    }

    public function getFailureMessageAttribute(): string
    {
        return match ($this->transaction_status) {
            self::STATUS_CANCEL => 'Pembayaran dibatalkan. Anda dapat mencoba kembali dari halaman detail pesanan.',
            self::STATUS_DENY => 'Pembayaran ditolak. Silakan periksa metode pembayaran atau coba kembali.',
            self::STATUS_EXPIRE => 'Batas waktu pembayaran telah berakhir. Silakan mulai pembayaran kembali.',
            default => 'Pembayaran belum berhasil. Silakan periksa kembali status pesanan Anda.',
        };
    }
}
