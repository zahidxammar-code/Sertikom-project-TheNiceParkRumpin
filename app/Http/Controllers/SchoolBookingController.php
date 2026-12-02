<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSchoolBookingRequest;
use App\Models\Booking;
use App\Models\SchoolBookingDetail;
use App\Models\SchoolPackage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class SchoolBookingController extends Controller
{
    public function store(StoreSchoolBookingRequest $request, SchoolPackage $schoolPackage): RedirectResponse
    {
        if (! $schoolPackage->is_active) {
            return back()->with('error', 'Paket kunjungan sekolah yang dipilih sedang tidak aktif.');
        }

        $validated = $request->validated();
        $quantity = (int) $validated['quantity'];

        // Server-side price calculation
        $unitPrice = (int) $schoolPackage->price_per_student;
        $totalAmount = $unitPrice * $quantity;

        $booking = DB::transaction(function () use ($request, $schoolPackage, $validated, $quantity, $unitPrice, $totalAmount): Booking {
            $booking = Booking::create([
                'booking_code' => Booking::generateBookingCode(Booking::TYPE_SCHOOL),
                'user_id' => $request->user()->id,
                'booking_type' => Booking::TYPE_SCHOOL,
                'school_package_id' => $schoolPackage->id,
                'visit_date' => $validated['visit_date'],
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'total_amount' => $totalAmount,
                'status' => Booking::STATUS_PENDING_REVIEW,
                'notes' => $validated['notes'] ?? null,
            ]);

            SchoolBookingDetail::create([
                'booking_id' => $booking->id,
                'school_name' => $validated['school_name'],
                'pic_name' => $validated['pic_name'],
                'pic_email' => $validated['pic_email'],
                'pic_phone' => $validated['pic_phone'],
            ]);

            return $booking;
        });

        return redirect()
            ->route('bookings.show', $booking)
            ->with('success', 'Pengajuan kunjungan sekolah berhasil dikirim dan sedang menunggu persetujuan admin.');
    }
}
