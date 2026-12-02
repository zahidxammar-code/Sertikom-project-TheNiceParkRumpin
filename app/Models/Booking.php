<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Booking extends Model
{
    use HasFactory;

    public const TYPE_GENERAL = 'general';

    public const TYPE_SCHOOL = 'school';

    public const STATUS_PENDING_REVIEW = 'pending_review';

    public const STATUS_REJECTED = 'rejected';

    public const STATUS_WAITING_PAYMENT = 'waiting_payment';

    public const STATUS_PAID = 'paid';

    public const STATUS_CANCELLED = 'cancelled';

    protected $fillable = [
        'booking_code',
        'user_id',
        'booking_type',
        'ticket_id',
        'school_package_id',
        'visit_date',
        'quantity',
        'unit_price',
        'total_amount',
        'status',
        'notes',
        'admin_notes',
        'reviewed_by',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'visit_date' => 'date',
            'quantity' => 'integer',
            'unit_price' => 'integer',
            'total_amount' => 'integer',
            'reviewed_at' => 'datetime',
        ];
    }

    public static function generateBookingCode(string $type): string
    {
        $prefix = $type === self::TYPE_SCHOOL ? 'SCH' : 'NPR';

        do {
            $code = sprintf('%s-%s-%s', $prefix, now()->format('Ymd'), strtoupper(Str::random(5)));
        } while (self::where('booking_code', $code)->exists());

        return $code;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    public function schoolPackage(): BelongsTo
    {
        return $this->belongsTo(SchoolPackage::class);
    }

    public function schoolDetail(): HasOne
    {
        return $this->hasOne(SchoolBookingDetail::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class)->latest('id');
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function eTicket(): HasOne
    {
        return $this->hasOne(ETicket::class);
    }

    public function isGeneral(): bool
    {
        return $this->booking_type === self::TYPE_GENERAL;
    }

    public function isSchool(): bool
    {
        return $this->booking_type === self::TYPE_SCHOOL;
    }

    public function canBePaid(): bool
    {
        return $this->status === self::STATUS_WAITING_PAYMENT;
    }

    public function isPaid(): bool
    {
        return $this->status === self::STATUS_PAID;
    }

    public function scopeCountsTowardTicketQuota(Builder $query): Builder
    {
        return $query
            ->where('booking_type', self::TYPE_GENERAL)
            ->whereIn('status', [self::STATUS_WAITING_PAYMENT, self::STATUS_PAID]);
    }

    public function getItemNameAttribute(): string
    {
        if ($this->isSchool()) {
            return $this->schoolPackage?->name ?? 'Paket Kunjungan Sekolah';
        }

        return $this->ticket?->name ?? 'Tiket Masuk Wisata';
    }

    public function getFormattedTotalAttribute(): string
    {
        return 'Rp '.number_format($this->total_amount, 0, ',', '.');
    }

    public function getFormattedUnitPriceAttribute(): string
    {
        return 'Rp '.number_format($this->unit_price, 0, ',', '.');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING_REVIEW => 'Menunggu Persetujuan',
            self::STATUS_REJECTED => 'Ditolak',
            self::STATUS_WAITING_PAYMENT => 'Menunggu Pembayaran',
            self::STATUS_PAID => 'Lunas / Terverifikasi',
            self::STATUS_CANCELLED => 'Dibatalkan',
            default => ucfirst(str_replace('_', ' ', $this->status)),
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING_REVIEW => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
            self::STATUS_REJECTED => 'bg-danger-subtle text-danger-emphasis border border-danger-subtle',
            self::STATUS_WAITING_PAYMENT => 'bg-info-subtle text-info-emphasis border border-info-subtle',
            self::STATUS_PAID => 'bg-success-subtle text-success-emphasis border border-success-subtle',
            self::STATUS_CANCELLED => 'bg-secondary-subtle text-secondary-emphasis border border-secondary-subtle',
            default => 'bg-light text-dark',
        };
    }
}
