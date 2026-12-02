<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\ETicket;
use App\Models\Payment;
use App\Models\SchoolPackage;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TicketingTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $customer;

    private User $otherCustomer;

    private Ticket $ticket;

    private SchoolPackage $schoolPackage;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $this->customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $this->otherCustomer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $this->ticket = Ticket::create([
            'name' => 'Tiket Masuk Reguler',
            'slug' => 'tiket-masuk-reguler',
            'description' => 'Akses wisata alam The Nice Park Rumpin.',
            'price' => 35000,
            'terms' => 'Berlaku 1 hari.',
            'is_active' => true,
        ]);

        $this->schoolPackage = SchoolPackage::create([
            'name' => 'Paket Edukasi SD',
            'slug' => 'paket-edukasi-sd',
            'description' => 'Wisata edukasi anak sekolah dasar.',
            'price_per_student' => 65000,
            'min_students' => 20,
            'facilities' => "Tiket masuk\nMakan siang\nPemandu",
            'terms' => 'Minimal 20 peserta.',
            'is_active' => true,
        ]);
    }

    public function test_public_pages_render_successfully(): void
    {
        $this->get('/')->assertOk()->assertSee('The Nice Park Rumpin');
        $this->get('/tiket')->assertOk()->assertSee('Tiket Masuk Reguler');
        $this->get('/tiket/'.$this->ticket->slug)->assertOk()->assertSee('Rp 35.000');
        $this->get('/paket-sekolah')->assertOk()->assertSee('Paket Edukasi SD');
        $this->get('/paket-sekolah/'.$this->schoolPackage->slug)->assertOk()->assertSee('Rp 65.000');
    }

    public function test_role_based_access_control_is_enforced(): void
    {
        $this->actingAs($this->customer)
            ->get('/admin/dashboard')
            ->assertForbidden();

        $this->actingAs($this->customer)
            ->get('/admin/tickets')
            ->assertForbidden();

        $this->actingAs($this->admin)
            ->get('/dashboard')
            ->assertRedirect('/admin/dashboard');

        $this->actingAs($this->admin)
            ->post('/tiket/'.$this->ticket->slug.'/pesan', [
                'visit_date' => now()->addDay()->toDateString(),
                'quantity' => 2,
            ])
            ->assertForbidden();
    }

    public function test_general_ticket_booking_calculates_price_on_server(): void
    {
        $response = $this->actingAs($this->customer)
            ->post('/tiket/'.$this->ticket->slug.'/pesan', [
                'visit_date' => now()->addDays(2)->toDateString(),
                'quantity' => 3,
                // Attempted client tampering should be ignored
                'unit_price' => 100,
                'total_amount' => 300,
                'status' => Booking::STATUS_PAID,
            ]);

        $booking = Booking::firstOrFail();

        $response->assertRedirect(route('bookings.show', $booking));
        $this->assertEquals(Booking::TYPE_GENERAL, $booking->booking_type);
        $this->assertEquals(35000, $booking->unit_price);
        $this->assertEquals(105000, $booking->total_amount);
        $this->assertEquals(Booking::STATUS_WAITING_PAYMENT, $booking->status);
    }

    public function test_general_ticket_quota_counts_ordered_quantity_and_prevents_overbooking(): void
    {
        $this->ticket->update(['max_tickets' => 5]);

        Booking::create([
            'booking_code' => 'NPR-QUOTA-PAID',
            'user_id' => $this->customer->id,
            'booking_type' => Booking::TYPE_GENERAL,
            'ticket_id' => $this->ticket->id,
            'visit_date' => now()->addDay()->toDateString(),
            'quantity' => 2,
            'unit_price' => 35000,
            'total_amount' => 70000,
            'status' => Booking::STATUS_PAID,
        ]);
        Booking::create([
            'booking_code' => 'NPR-QUOTA-WAITING',
            'user_id' => $this->otherCustomer->id,
            'booking_type' => Booking::TYPE_GENERAL,
            'ticket_id' => $this->ticket->id,
            'visit_date' => now()->addDay()->toDateString(),
            'quantity' => 1,
            'unit_price' => 35000,
            'total_amount' => 35000,
            'status' => Booking::STATUS_WAITING_PAYMENT,
        ]);
        Booking::create([
            'booking_code' => 'NPR-QUOTA-CANCELLED',
            'user_id' => $this->otherCustomer->id,
            'booking_type' => Booking::TYPE_GENERAL,
            'ticket_id' => $this->ticket->id,
            'visit_date' => now()->addDay()->toDateString(),
            'quantity' => 20,
            'unit_price' => 35000,
            'total_amount' => 700000,
            'status' => Booking::STATUS_CANCELLED,
        ]);

        $this->get(route('tickets.index'))
            ->assertOk()
            ->assertSee('3 /')
            ->assertSee('5 tiket');
        $this->get(route('tickets.show', $this->ticket->slug))
            ->assertOk()
            ->assertSee('3 /')
            ->assertSee('5 tiket');

        $this->actingAs($this->customer)
            ->post(route('bookings.store', $this->ticket->slug), [
                'visit_date' => now()->addDays(2)->toDateString(),
                'quantity' => 3,
            ])
            ->assertSessionHasErrors('quantity');

        $this->actingAs($this->customer)
            ->post(route('bookings.store', $this->ticket->slug), [
                'visit_date' => now()->addDays(2)->toDateString(),
                'quantity' => 2,
            ])
            ->assertRedirect();

        $this->get(route('tickets.index'))
            ->assertOk()
            ->assertSee('5 /')
            ->assertSee('Tiket Habis');
        $this->get(route('tickets.show', $this->ticket->slug))
            ->assertOk()
            ->assertSee('Tiket telah habis terjual.')
            ->assertDontSee('name="quantity"', false);

        $this->actingAs($this->customer)
            ->post(route('bookings.store', $this->ticket->slug), [
                'visit_date' => now()->addDays(2)->toDateString(),
                'quantity' => 1,
            ])
            ->assertSessionHasErrors('quantity');

        $this->actingAs($this->admin)
            ->put(route('admin.tickets.update', $this->ticket), [
                'name' => $this->ticket->name,
                'description' => $this->ticket->description,
                'price' => $this->ticket->price,
                'max_tickets' => 4,
                'terms' => $this->ticket->terms,
                'is_active' => '1',
            ])
            ->assertSessionHasErrors('max_tickets');

        $this->assertDatabaseHas('tickets', [
            'id' => $this->ticket->id,
            'max_tickets' => 5,
        ]);
    }

    public function test_customer_cannot_access_other_customers_booking_or_eticket(): void
    {
        $booking = Booking::create([
            'booking_code' => 'NPR-TEST-001',
            'user_id' => $this->customer->id,
            'booking_type' => Booking::TYPE_GENERAL,
            'ticket_id' => $this->ticket->id,
            'visit_date' => now()->addDay()->toDateString(),
            'quantity' => 2,
            'unit_price' => 35000,
            'total_amount' => 70000,
            'status' => Booking::STATUS_PAID,
        ]);

        ETicket::create([
            'booking_id' => $booking->id,
            'ticket_code' => 'ETK-NPR-OWNER01',
            'qr_token' => 'token-owner-123',
            'status' => ETicket::STATUS_VALID,
            'issued_at' => now(),
        ]);

        $this->actingAs($this->otherCustomer)
            ->get(route('bookings.show', $booking))
            ->assertForbidden();

        $this->actingAs($this->otherCustomer)
            ->get(route('bookings.pay', $booking))
            ->assertForbidden();

        $this->actingAs($this->otherCustomer)
            ->get(route('bookings.e-ticket', $booking))
            ->assertForbidden();
    }

    public function test_school_booking_requires_admin_approval_before_payment(): void
    {
        $this->actingAs($this->customer)
            ->post('/paket-sekolah/'.$this->schoolPackage->slug.'/ajukan', [
                'school_name' => 'SDN Rumpin 02',
                'pic_name' => 'Ibu Ani',
                'pic_email' => 'ani@sdnrumpin.sch.id',
                'pic_phone' => '08123456789',
                'visit_date' => now()->addDays(10)->toDateString(),
                'quantity' => 30,
                'notes' => 'Butuh aula.',
            ])
            ->assertRedirect();

        $booking = Booking::with('schoolDetail')->firstOrFail();

        $this->assertEquals(Booking::STATUS_PENDING_REVIEW, $booking->status);
        $this->assertEquals(1950000, $booking->total_amount);
        $this->assertEquals('SDN Rumpin 02', $booking->schoolDetail->school_name);

        // Cannot pay while pending review
        $this->actingAs($this->customer)
            ->get(route('bookings.pay', $booking))
            ->assertForbidden();

        // Admin approves
        $this->actingAs($this->admin)
            ->post(route('admin.school-bookings.approve', $booking), [
                'admin_notes' => 'Jadwal tersedia.',
            ])
            ->assertRedirect();

        $booking->refresh();
        $this->assertEquals(Booking::STATUS_WAITING_PAYMENT, $booking->status);
    }

    public function test_admin_can_reject_school_booking_and_payment_remains_blocked(): void
    {
        $booking = Booking::create([
            'booking_code' => 'SCH-TEST-REJ',
            'user_id' => $this->customer->id,
            'booking_type' => Booking::TYPE_SCHOOL,
            'school_package_id' => $this->schoolPackage->id,
            'visit_date' => now()->addDays(10)->toDateString(),
            'quantity' => 25,
            'unit_price' => 65000,
            'total_amount' => 1625000,
            'status' => Booking::STATUS_PENDING_REVIEW,
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.school-bookings.reject', $booking), [
                'admin_notes' => 'Kuota tanggal kunjungan sudah penuh.',
            ])
            ->assertRedirect();

        $booking->refresh();
        $this->assertEquals(Booking::STATUS_REJECTED, $booking->status);

        $this->actingAs($this->customer)
            ->get(route('bookings.pay', $booking))
            ->assertForbidden();
    }

    public function test_midtrans_payment_and_idempotent_webhook_issue_eticket(): void
    {
        Config::set('services.midtrans.server_key', 'SB-Mid-server-TESTKEY');
        Config::set('services.midtrans.is_production', false);

        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-token-123',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-token-123',
            ], 201),
            'https://api.sandbox.midtrans.com/v2/*' => Http::response([
                'order_id' => 'NPR-TEST-PAY-P1',
                'status_code' => '200',
                'gross_amount' => '70000.00',
                'transaction_status' => 'settlement',
                'payment_type' => 'qris',
                'transaction_id' => 'mid-tx-999',
                'fraud_status' => 'accept',
            ], 200),
        ]);

        $booking = Booking::create([
            'booking_code' => 'NPR-TEST-PAY',
            'user_id' => $this->customer->id,
            'booking_type' => Booking::TYPE_GENERAL,
            'ticket_id' => $this->ticket->id,
            'visit_date' => now()->addDays(2)->toDateString(),
            'quantity' => 2,
            'unit_price' => 35000,
            'total_amount' => 70000,
            'status' => Booking::STATUS_WAITING_PAYMENT,
        ]);

        // E-Ticket cannot be viewed before payment is verified
        $this->actingAs($this->customer)
            ->get(route('bookings.e-ticket', $booking))
            ->assertForbidden();

        // Initiate Snap payment
        $this->actingAs($this->customer)
            ->get(route('bookings.pay', $booking))
            ->assertRedirect('https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-token-123');

        $payment = Payment::where('booking_id', $booking->id)->firstOrFail();
        $this->assertEquals('snap-token-123', $payment->snap_token);

        $this->actingAs($this->customer)
            ->get(route('bookings.show', $booking))
            ->assertOk()
            ->assertSee('Bayar Sekarang')
            ->assertDontSee('Midtrans')
            ->assertDontSee('NPR-TEST-PAY-P1');

        // Invalid signature must be rejected
        $this->postJson(route('midtrans.notification'), [
            'order_id' => $payment->midtrans_order_id,
            'status_code' => '200',
            'gross_amount' => '70000.00',
            'signature_key' => 'invalid-signature',
            'transaction_status' => 'settlement',
        ])->assertForbidden();

        // Valid signature webhook
        $signature = hash('sha512', $payment->midtrans_order_id.'200'.'70000.00'.'SB-Mid-server-TESTKEY');
        $payload = [
            'order_id' => $payment->midtrans_order_id,
            'status_code' => '200',
            'gross_amount' => '70000.00',
            'signature_key' => $signature,
            'transaction_status' => 'settlement',
            'payment_type' => 'qris',
            'transaction_id' => 'mid-tx-999',
            'fraud_status' => 'accept',
        ];

        $this->postJson(route('midtrans.notification'), $payload)->assertOk();
        // Duplicate webhook must be idempotent
        $this->postJson(route('midtrans.notification'), $payload)->assertOk();

        $booking->refresh();
        $this->assertEquals(Booking::STATUS_PAID, $booking->status);
        $this->assertEquals(1, ETicket::where('booking_id', $booking->id)->count());

        $this->actingAs($this->customer)
            ->get(route('bookings.show', $booking))
            ->assertOk()
            ->assertSee('Pembayaran Berhasil!', false)
            ->assertSee('Terima kasih! Pembayaran Anda telah berhasil. E-ticket Anda sekarang sudah tersedia.', false)
            ->assertSee('Lihat E-Ticket', false);

        $this->get(route('bookings.show', $booking))
            ->assertOk()
            ->assertDontSee('sweetalert2@11', false);

        // Customer can now view E-Ticket
        $this->actingAs($this->customer)
            ->get(route('bookings.e-ticket', $booking))
            ->assertOk()
            ->assertSee($booking->eTicket->ticket_code);
    }

    public function test_school_payment_webhook_shows_success_alert_and_issues_eticket(): void
    {
        Config::set('services.midtrans.server_key', 'SB-Mid-server-TESTKEY');
        Config::set('services.midtrans.is_production', false);

        $booking = Booking::create([
            'booking_code' => 'SCH-TEST-PAID',
            'user_id' => $this->customer->id,
            'booking_type' => Booking::TYPE_SCHOOL,
            'school_package_id' => $this->schoolPackage->id,
            'visit_date' => now()->addDays(10)->toDateString(),
            'quantity' => 25,
            'unit_price' => 65000,
            'total_amount' => 1625000,
            'status' => Booking::STATUS_WAITING_PAYMENT,
        ]);
        Payment::create([
            'booking_id' => $booking->id,
            'midtrans_order_id' => 'SCH-TEST-PAID-P1',
            'gross_amount' => 1625000,
            'transaction_status' => Payment::STATUS_PENDING,
        ]);

        Http::fake([
            'https://api.sandbox.midtrans.com/v2/*' => Http::response([
                'order_id' => 'SCH-TEST-PAID-P1',
                'gross_amount' => '1625000.00',
                'transaction_status' => 'settlement',
                'payment_type' => 'bank_transfer',
                'transaction_id' => 'school-tx-1',
                'fraud_status' => 'accept',
            ], 200),
        ]);

        $signature = hash('sha512', 'SCH-TEST-PAID-P1'.'200'.'1625000.00'.'SB-Mid-server-TESTKEY');
        $this->postJson(route('midtrans.notification'), [
            'order_id' => 'SCH-TEST-PAID-P1',
            'status_code' => '200',
            'gross_amount' => '1625000.00',
            'signature_key' => $signature,
            'transaction_status' => 'settlement',
        ])->assertOk();

        $booking->refresh();
        $this->assertSame(Booking::STATUS_PAID, $booking->status);
        $this->assertDatabaseHas('e_tickets', ['booking_id' => $booking->id]);

        $this->actingAs($this->customer)
            ->get(route('bookings.show', $booking))
            ->assertOk()
            ->assertSee('Pembayaran Berhasil!', false)
            ->assertSee('Lihat E-Ticket', false);

        $this->actingAs($this->customer)
            ->get(route('bookings.e-ticket', $booking))
            ->assertOk();
    }

    public function test_payment_status_poll_notifies_once_after_verified_webhook(): void
    {
        Config::set('services.midtrans.server_key', 'SB-Mid-server-TESTKEY');

        $booking = Booking::create([
            'booking_code' => 'NPR-TEST-POLL',
            'user_id' => $this->customer->id,
            'booking_type' => Booking::TYPE_GENERAL,
            'ticket_id' => $this->ticket->id,
            'visit_date' => now()->addDays(2)->toDateString(),
            'quantity' => 1,
            'unit_price' => 35000,
            'total_amount' => 35000,
            'status' => Booking::STATUS_WAITING_PAYMENT,
        ]);
        $payment = Payment::create([
            'booking_id' => $booking->id,
            'midtrans_order_id' => 'NPR-TEST-POLL-P1',
            'gross_amount' => 35000,
            'transaction_status' => Payment::STATUS_PENDING,
        ]);
        $signature = hash('sha512', $payment->midtrans_order_id.'200'.'35000.00'.'SB-Mid-server-TESTKEY');

        Http::fake([
            'https://api.sandbox.midtrans.com/v2/*' => Http::response([
                'order_id' => $payment->midtrans_order_id,
                'gross_amount' => '35000.00',
                'transaction_status' => 'settlement',
                'fraud_status' => 'accept',
            ], 200),
        ]);

        $this->postJson(route('midtrans.notification'), [
            'order_id' => $payment->midtrans_order_id,
            'status_code' => '200',
            'gross_amount' => '35000.00',
            'signature_key' => $signature,
            'transaction_status' => 'settlement',
        ])->assertOk();

        $this->actingAs($this->customer)
            ->getJson(route('bookings.payment-status', $booking))
            ->assertOk()
            ->assertJsonPath('state', 'paid')
            ->assertJsonPath('notification.title', 'Pembayaran Berhasil!');

        $this->actingAs($this->customer)
            ->getJson(route('bookings.payment-status', $booking))
            ->assertOk()
            ->assertJsonPath('state', 'paid')
            ->assertJsonPath('notification', null);
    }

    public function test_pending_and_failed_payments_never_show_success_alert(): void
    {
        Config::set('services.midtrans.server_key', 'SB-Mid-server-TESTKEY');
        Config::set('services.midtrans.is_production', false);

        $pendingBooking = Booking::create([
            'booking_code' => 'NPR-TEST-PENDING',
            'user_id' => $this->customer->id,
            'booking_type' => Booking::TYPE_GENERAL,
            'ticket_id' => $this->ticket->id,
            'visit_date' => now()->addDays(2)->toDateString(),
            'quantity' => 1,
            'unit_price' => 35000,
            'total_amount' => 35000,
            'status' => Booking::STATUS_WAITING_PAYMENT,
        ]);
        Payment::create([
            'booking_id' => $pendingBooking->id,
            'midtrans_order_id' => 'NPR-TEST-PENDING-P1',
            'gross_amount' => 35000,
            'transaction_status' => Payment::STATUS_PENDING,
        ]);

        $failedBooking = Booking::create([
            'booking_code' => 'NPR-TEST-FAILED',
            'user_id' => $this->otherCustomer->id,
            'booking_type' => Booking::TYPE_GENERAL,
            'ticket_id' => $this->ticket->id,
            'visit_date' => now()->addDays(2)->toDateString(),
            'quantity' => 1,
            'unit_price' => 35000,
            'total_amount' => 35000,
            'status' => Booking::STATUS_WAITING_PAYMENT,
        ]);
        Payment::create([
            'booking_id' => $failedBooking->id,
            'midtrans_order_id' => 'NPR-TEST-FAILED-P1',
            'gross_amount' => 35000,
            'transaction_status' => Payment::STATUS_PENDING,
        ]);

        Http::fake(function ($request) {
            $transactionStatus = str_contains($request->url(), 'NPR-TEST-FAILED-P1')
                ? Payment::STATUS_EXPIRE
                : Payment::STATUS_PENDING;

            return Http::response([
                'gross_amount' => '35000.00',
                'transaction_status' => $transactionStatus,
            ], 200);
        });

        $this->actingAs($this->customer)
            ->post(route('bookings.check-status', $pendingBooking))
            ->assertRedirect(route('bookings.show', $pendingBooking))
            ->assertSessionHas('payment_alert.title', 'Menunggu Pembayaran');

        $this->get(route('bookings.show', $pendingBooking))
            ->assertOk()
            ->assertSee('Menunggu Pembayaran', false)
            ->assertDontSee('Pembayaran Berhasil!', false);

        $this->actingAs($this->otherCustomer)
            ->post(route('bookings.check-status', $failedBooking))
            ->assertRedirect(route('bookings.show', $failedBooking))
            ->assertSessionHas('payment_alert.title', 'Pembayaran Tidak Berhasil');

        $this->get(route('bookings.show', $failedBooking))
            ->assertOk()
            ->assertSee('Pembayaran Tidak Berhasil', false)
            ->assertDontSee('Pembayaran Berhasil!', false);

        $this->assertSame(Booking::STATUS_WAITING_PAYMENT, $pendingBooking->fresh()->status);
        $this->assertSame(Booking::STATUS_WAITING_PAYMENT, $failedBooking->fresh()->status);
        $this->assertSame(Payment::STATUS_PENDING, $pendingBooking->latestPayment()->first()->transaction_status);
        $this->assertSame(Payment::STATUS_EXPIRE, $failedBooking->latestPayment()->first()->transaction_status);
        $this->assertDatabaseMissing('e_tickets', ['booking_id' => $pendingBooking->id]);
        $this->assertDatabaseMissing('e_tickets', ['booking_id' => $failedBooking->id]);
    }

    public function test_admin_can_crud_tickets_and_school_packages(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.tickets.create'))
            ->assertOk()
            ->assertSee('Maks Tiket');

        $this->actingAs($this->admin)
            ->get(route('admin.tickets.edit', $this->ticket))
            ->assertOk()
            ->assertSee('Maks Tiket');

        $this->actingAs($this->admin)
            ->post(route('admin.tickets.store'), [
                'name' => 'Tiket VIP Wahana',
                'price' => 95000,
                'max_tickets' => 100,
                'description' => 'Akses semua wahana.',
                'terms' => 'Berlaku 1 hari.',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.tickets.index'));

        $this->assertDatabaseHas('tickets', ['name' => 'Tiket VIP Wahana', 'price' => 95000]);

        $this->actingAs($this->admin)
            ->get(route('admin.tickets.index'))
            ->assertOk()
            ->assertSee('Terpesan / Maks')
            ->assertSee('0 /')
            ->assertSee('100 tiket');

        $this->actingAs($this->admin)
            ->post(route('admin.school-packages.store'), [
                'name' => 'Paket Kemah Pelajar',
                'price_per_student' => 120000,
                'min_students' => 30,
                'description' => 'Program berkemah edukatif.',
                'facilities' => "Tenda\nApi unggun",
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.school-packages.index'));

        $this->assertDatabaseHas('school_packages', ['name' => 'Paket Kemah Pelajar', 'price_per_student' => 120000]);
    }

    public function test_admin_bookings_index_uses_eager_loading_without_n_plus_one(): void
    {
        for ($i = 1; $i <= 5; $i++) {
            Booking::create([
                'booking_code' => "NPR-BULK-{$i}",
                'user_id' => $this->customer->id,
                'booking_type' => Booking::TYPE_GENERAL,
                'ticket_id' => $this->ticket->id,
                'visit_date' => now()->addDays($i)->toDateString(),
                'quantity' => $i,
                'unit_price' => 35000,
                'total_amount' => 35000 * $i,
                'status' => Booking::STATUS_WAITING_PAYMENT,
            ]);
        }

        DB::enableQueryLog();
        $this->actingAs($this->admin)->get(route('admin.bookings.index'))->assertOk();
        $queryCount = count(DB::getQueryLog());
        DB::disableQueryLog();

        // With eager loading, query count remains small & constant (under 15 queries)
        $this->assertLessThan(15, $queryCount);
    }
}
