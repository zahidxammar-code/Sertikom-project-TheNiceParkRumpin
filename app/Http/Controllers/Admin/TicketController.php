<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TicketRequest;
use App\Models\Ticket;
use Illuminate\Http\RedirectResponse;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function index(): View
    {
        $tickets = Ticket::query()
            ->withSum([
                'bookings as ordered_quantity' => fn (Builder $query) => $query->countsTowardTicketQuota(),
            ], 'quantity')
            ->latest()
            ->paginate(10);

        return view('admin.tickets.index', compact('tickets'));
    }

    public function create(): View
    {
        return view('admin.tickets.create');
    }

    public function store(TicketRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['slug'] = $this->generateUniqueSlug($data['name']);
        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('tickets', 'public');
        }

        Ticket::create($data);

        return redirect()
            ->route('admin.tickets.index')
            ->with('success', 'Tiket wisata berhasil ditambahkan.');
    }

    public function edit(Ticket $ticket): View
    {
        return view('admin.tickets.edit', compact('ticket'));
    }

    public function update(TicketRequest $request, Ticket $ticket): RedirectResponse
    {
        $data = $request->validated();
        $data['is_active'] = $request->boolean('is_active');

        if ($ticket->name !== $data['name']) {
            $data['slug'] = $this->generateUniqueSlug($data['name'], $ticket->id);
        }

        $previousImage = $ticket->image;
        $newImage = null;

        if ($request->hasFile('image')) {
            $newImage = $request->file('image')->store('tickets', 'public');
            $data['image'] = $newImage;
        }

        $reservedQuantity = DB::transaction(function () use ($ticket, $data): ?int {
            /** @var Ticket $lockedTicket */
            $lockedTicket = Ticket::query()
                ->whereKey($ticket->id)
                ->lockForUpdate()
                ->firstOrFail();

            $orderedQuantity = (int) $lockedTicket->bookings()
                ->countsTowardTicketQuota()
                ->sum('quantity');

            if ((int) $data['max_tickets'] < $orderedQuantity) {
                return $orderedQuantity;
            }

            $lockedTicket->update($data);

            return null;
        });

        if ($reservedQuantity !== null) {
            if ($newImage) {
                Storage::disk('public')->delete($newImage);
            }

            return back()
                ->withInput()
                ->withErrors([
                    'max_tickets' => "Maksimal tiket tidak boleh kurang dari {$reservedQuantity} tiket yang sudah dipesan.",
                ]);
        }

        if ($newImage && $previousImage && ! str_starts_with($previousImage, 'http')) {
            Storage::disk('public')->delete($previousImage);
        }

        return redirect()
            ->route('admin.tickets.index')
            ->with('success', 'Data tiket berhasil diperbarui.');
    }

    public function destroy(Ticket $ticket): RedirectResponse
    {
        if ($ticket->bookings()->exists()) {
            $ticket->update(['is_active' => false]);

            return redirect()
                ->route('admin.tickets.index')
                ->with('info', 'Tiket memiliki riwayat pesanan sehingga dinonaktifkan alih-alih dihapus permanen.');
        }

        if ($ticket->image && ! str_starts_with($ticket->image, 'http')) {
            Storage::disk('public')->delete($ticket->image);
        }

        $ticket->delete();

        return redirect()
            ->route('admin.tickets.index')
            ->with('success', 'Tiket berhasil dihapus.');
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name);
        $slug = $base;
        $counter = 1;

        while (
            Ticket::query()
                ->where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
