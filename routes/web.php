<?php

use App\Http\Controllers\Admin\AdminBookingController;
use App\Http\Controllers\Admin\AdminCategoryController;
use App\Http\Controllers\Admin\AdminCouponController;
use App\Http\Controllers\Admin\AdminEventController;
use App\Http\Controllers\Admin\AdminPayoutController;
use App\Http\Controllers\Admin\AdminSettingController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Organizer\OrganizerDashboardController;
use App\Http\Controllers\Organizer\OrganizerEventController;
use App\Http\Controllers\Organizer\OrganizerPayoutController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/features', [HomeController::class, 'features'])->name('features');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'submitContact'])->name('contact.submit');
Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{slug}', [EventController::class, 'show'])->name('events.show');
Route::post('/coupons/apply', [BookingController::class, 'applyCoupon'])->name('coupons.apply');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| User Portal & Bookings (Requires Authentication)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/events/{event}/book', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/my-bookings', [BookingController::class, 'index'])->name('user.bookings');
    Route::get('/tickets/{reference}', [BookingController::class, 'show'])->name('bookings.ticket');
    Route::get('/tickets/{reference}/pdf', [BookingController::class, 'downloadPdf'])->name('bookings.pdf');
    Route::get('/tickets/{reference}/download-pdf', [BookingController::class, 'downloadPdf'])->name('tickets.pdf');
    Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
});

/*
|--------------------------------------------------------------------------
| Multi-Vendor Organizer Portal (Role: Organizer / Admin)
|--------------------------------------------------------------------------
*/
Route::prefix('organizer')->name('organizer.')->middleware(['auth', 'organizer'])->group(function () {
    Route::get('/', [OrganizerDashboardController::class, 'index'])->name('dashboard');
    Route::resource('events', OrganizerEventController::class)->except(['show']);
    Route::get('/events/{event}/attendees', [OrganizerEventController::class, 'attendees'])->name('events.attendees');
    Route::get('/payouts', [OrganizerPayoutController::class, 'index'])->name('payouts.index');
    Route::post('/payouts/request', [OrganizerPayoutController::class, 'requestPayout'])->name('payouts.request');
});

/*
|--------------------------------------------------------------------------
| Admin Portal (Requires Authentication & Admin Role)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Event Management CRUD
    Route::resource('events', AdminEventController::class)->except(['show']);

    // Attendee & Booking Management
    Route::get('/bookings', [AdminBookingController::class, 'index'])->name('bookings.index');
    Route::post('/bookings/{booking}/attendance', [AdminBookingController::class, 'toggleAttendance'])->name('bookings.attendance');
    Route::post('/bookings/{booking}/cancel', [AdminBookingController::class, 'cancel'])->name('bookings.cancel');
    Route::get('/bookings/export', [AdminBookingController::class, 'exportCsv'])->name('bookings.export');

    // Live Gate QR Scanner
    Route::get('/scan', [AdminBookingController::class, 'scanner'])->name('bookings.scanner');
    Route::post('/scan/verify', [AdminBookingController::class, 'verifyQr'])->name('bookings.verify-qr');

    // Category Management
    Route::resource('categories', AdminCategoryController::class)->except(['create', 'show', 'edit']);

    // Promo Codes / Coupons Management
    Route::resource('coupons', AdminCouponController::class)->except(['show', 'edit', 'update', 'create']);
    Route::post('/coupons/{coupon}/toggle', [AdminCouponController::class, 'toggle'])->name('coupons.toggle');

    // Organizer Payout Management
    Route::get('/payouts', [AdminPayoutController::class, 'index'])->name('payouts.index');
    Route::post('/payouts/{payout}/process', [AdminPayoutController::class, 'process'])->name('payouts.process');

    // Dynamic Site Content & Settings Management (Razorpay, Brevo, Branding)
    Route::get('/settings', [AdminSettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [AdminSettingController::class, 'update'])->name('settings.update');
    Route::post('/settings/test-brevo', [AdminSettingController::class, 'testBrevo'])->name('settings.test-brevo');
});
