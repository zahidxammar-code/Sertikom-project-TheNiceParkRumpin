<?php

use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\SchoolBookingController as AdminSchoolBookingController;
use App\Http\Controllers\Admin\SchoolPackageController as AdminSchoolPackageController;
use App\Http\Controllers\Admin\TicketController as AdminTicketController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ETicketController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SchoolBookingController;
use App\Http\Controllers\SchoolPackageController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;

// Public pages
Route::get('/', HomeController::class)->name('home');
Route::get('/tiket', [TicketController::class, 'index'])->name('tickets.index');
Route::get('/tiket/{ticket:slug}', [TicketController::class, 'show'])->name('tickets.show');
Route::get('/paket-sekolah', [SchoolPackageController::class, 'index'])->name('school-packages.index');
Route::get('/paket-sekolah/{schoolPackage:slug}', [SchoolPackageController::class, 'show'])->name('school-packages.show');
Route::get('/kontak', [ContactController::class, 'index'])->name('contact');
Route::post('/kontak', [ContactController::class, 'store'])->name('contact.send')->middleware('throttle:5,1');

// Midtrans server-to-server webhook notification (CSRF excluded in bootstrap/app.php)
Route::post('/midtrans/notification', [PaymentController::class, 'notification'])
    ->name('midtrans.notification');

// Shared authenticated routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', DashboardController::class)->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Customer routes
Route::middleware(['auth', 'role:customer'])->group(function () {
    Route::post('/tiket/{ticket:slug}/pesan', [BookingController::class, 'store'])
        ->name('bookings.store');
    Route::post('/paket-sekolah/{schoolPackage:slug}/ajukan', [SchoolBookingController::class, 'store'])
        ->name('school-bookings.store');

    Route::get('/pesanan', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/pesanan/{booking:booking_code}', [BookingController::class, 'show'])->name('bookings.show');
    Route::get('/pesanan/{booking:booking_code}/status', [BookingController::class, 'paymentStatus'])
        ->name('bookings.payment-status');
    Route::get('/pesanan/{booking:booking_code}/bayar', [PaymentController::class, 'pay'])->name('bookings.pay');
    Route::post('/pesanan/{booking:booking_code}/cek-status', [PaymentController::class, 'checkStatus'])
        ->name('bookings.check-status');
    Route::get('/pesanan/{booking:booking_code}/e-ticket', [ETicketController::class, 'show'])
        ->name('bookings.e-ticket');
});

// Admin routes
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');

        Route::resource('tickets', AdminTicketController::class)->except(['show']);
        Route::resource('school-packages', AdminSchoolPackageController::class)->except(['show']);

        Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
        Route::get('/bookings/{booking}', [AdminBookingController::class, 'show'])->name('bookings.show');
        Route::post('/bookings/{booking}/check-in', [AdminBookingController::class, 'markTicketUsed'])
            ->name('bookings.check-in');

        Route::get('/school-bookings', [AdminSchoolBookingController::class, 'index'])
            ->name('school-bookings.index');
        Route::get('/school-bookings/{booking}', [AdminSchoolBookingController::class, 'show'])
            ->name('school-bookings.show');
        Route::post('/school-bookings/{booking}/approve', [AdminSchoolBookingController::class, 'approve'])
            ->name('school-bookings.approve');
        Route::post('/school-bookings/{booking}/reject', [AdminSchoolBookingController::class, 'reject'])
            ->name('school-bookings.reject');
    });

require __DIR__.'/auth.php';
