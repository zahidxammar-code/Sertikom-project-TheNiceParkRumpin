<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SchoolBookingDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'school_name',
        'pic_name',
        'pic_email',
        'pic_phone',
    ];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
