<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SchoolBookingController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $search = trim($request->string('search')->toString());

        $bookings = Booking::query()
            ->with(['user', 'schoolPackage', 'schoolDetail', 'latestPayment', 'eTicket'])
            ->where('booking_type', Booking::TYPE_SCHOOL)
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($inner) use ($search) {
                    $inner->where('booking_code', 'like', "%{$search}%")
                        ->orWhereHas('schoolDetail', fn ($s) => $s->where('school_name', 'like', "%{$search}%")->orWhere('pic_name', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.school-bookings.index', compact('bookings', 'status', 'search'));
    }

    public function show(Booking $booking): View
    {
        abort_unless($booking->isSchool(), 404);

        $booking->load(['user', 'schoolPackage', 'schoolDetail', 'payments', 'latestPayment', 'eTicket', 'reviewer']);

        return view('admin.school-bookings.show', compact('booking'));
    }

    public function approve(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->isSchool(), 404);

        $validated = $request->validate([
            'admin_notes' => ['nullable', 'string', 'max:500'],
        ], [
            'admin_notes.max' => 'Catatan maksimal 500 karakter.',
        ]);

        $updated = DB::transaction(function () use ($request, $booking, $validated): bool {
            /** @var Booking $locked */
            $locked = Booking::query()->whereKey($booking->id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== Booking::STATUS_PENDING_REVIEW) {
                return false;
            }

            $locked->update([
                'status' => Booking::STATUS_WAITING_PAYMENT,
                'admin_notes' => $validated['admin_notes'] ?? 'Pengajuan kunjungan sekolah disetujui. Silakan lakukan pembayaran.',
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);

            return true;
        });

        if (! $updated) {
            return back()->with('error', 'Pengajuan ini sudah ditinjau sebelumnya.');
        }

        return redirect()
            ->route('admin.school-bookings.show', $booking)
            ->with('success', 'Pengajuan kunjungan sekolah disetujui. Pelanggan kini dapat melakukan pembayaran.');
    }

    public function reject(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->isSchool(), 404);

        $validated = $request->validate([
            'admin_notes' => ['required', 'string', 'min:5', 'max:500'],
        ], [
            'admin_notes.required' => 'Alasan penolakan wajib diisi.',
            'admin_notes.min' => 'Alasan penolakan minimal 5 karakter.',
            'admin_notes.max' => 'Alasan penolakan maksimal 500 karakter.',
        ]);

        $updated = DB::transaction(function () use ($request, $booking, $validated): bool {
            /** @var Booking $locked */
            $locked = Booking::query()->whereKey($booking->id)->lockForUpdate()->firstOrFail();

            if ($locked->status !== Booking::STATUS_PENDING_REVIEW) {
                return false;
            }

            $locked->update([
                'status' => Booking::STATUS_REJECTED,
                'admin_notes' => $validated['admin_notes'],
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ]);

            return true;
        });

        if (! $updated) {
            return back()->with('error', 'Pengajuan ini sudah ditinjau sebelumnya.');
        }

        return redirect()
            ->route('admin.school-bookings.show', $booking)
            ->with('success', 'Pengajuan kunjungan sekolah telah ditolak.');
    }
}
