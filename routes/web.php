<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\SeatController;
use App\Http\Controllers\Admin;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

// Halaman Landing Page Utama
// Multi-language Route
Route::get('lang/{locale}', \App\Http\Controllers\LocaleController::class)->name('lang.switch');

Route::get('/', function () {
    $groupedBuses = \App\Models\Bus::where('is_active', true)->get()->groupBy('type');
    return view('welcome', compact('groupedBuses'));
})->name('home');

Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::middleware(['auth', 'role:driver'])->group(function () {
    Route::post('/driver/{driver}/status', [\App\Http\Controllers\DriverStatusController::class, 'update'])->name('driver.status.update');
});

// Admin routes (existing admin group) – ensure admin can view drivers
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/drivers', [\App\Http\Controllers\Admin\DriverController::class, 'index'])->name('admin.drivers.index');
    Route::get('/admin/drivers/{driver}', [\App\Http\Controllers\Admin\DriverController::class, 'show'])->name('admin.drivers.show');
    Route::get('/admin/drivers/{driver}/position', [\App\Http\Controllers\Admin\DriverController::class, 'getPosition'])->name('admin.drivers.position');
    Route::post('/admin/drivers/{driver}/simulate', [\App\Http\Controllers\Admin\DriverController::class, 'simulateUpdate'])->name('admin.drivers.simulate');
});

// ─── Auth routes (Breeze) ────────────────────────────────────────────────────
require __DIR__.'/auth.php';

// ─── Profile (Breeze default) ────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ─── Rute untuk User (Penumpang) ─────────────────────────────────────────────
Route::middleware(['auth', 'role:user'])->group(function () {

    // Pencarian jadwal (halaman utama user)
    Route::get('/search', [SearchController::class, 'index'])->name('search.index');

    // Seat map
    Route::get('/schedules/{schedule}/seats', [SeatController::class, 'show'])->name('seats.show');

    // Booking
    Route::get('/bookings/create',          [BookingController::class, 'create'])->name('bookings.create');
    Route::post('/bookings',                [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/{booking}',       [BookingController::class, 'show'])->name('bookings.show');
    Route::post('/bookings/{booking}/pay',  [BookingController::class, 'confirmPayment'])->name('bookings.pay');
    Route::post('/bookings/{booking}/cancel', [BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::get('/history',                  [BookingController::class, 'history'])->name('bookings.history');
    Route::get('/bookings/{booking}/ticket', [BookingController::class, 'ticket'])->name('bookings.ticket');
    Route::delete('/bookings/{booking}',    [BookingController::class, 'destroy'])->name('bookings.destroy');
});

// ─── Rute untuk Admin ─────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    // Dashboard admin
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::post('/toggle-auto-schedule', [Admin\DashboardController::class, 'toggleAutoSchedule'])->name('toggle-auto-schedule');
    Route::post('/update-price-setting', [Admin\DashboardController::class, 'updatePriceSetting'])->name('update-price-setting');

    // CRUD Bus
    Route::resource('buses', Admin\BusController::class);
    
    // Kesiapan dan Kedatangan Armada
    Route::resource('bus-arrivals', Admin\BusArrivalController::class)->only(['index', 'store', 'destroy']);

    // API: Hitung jarak antar kota
    Route::get('calculate-distance', [Admin\RouteController::class, 'calculateDistance'])->name('calculate-distance');

    // API: Cek harga musim liburan
    Route::get('check-holiday-price', [Admin\ScheduleController::class, 'checkHolidayPrice'])->name('check-holiday-price');

    // CRUD Rute
    Route::resource('routes', Admin\RouteController::class);

    // CRUD Jadwal
    Route::resource('schedules', Admin\ScheduleController::class);

    // Laporan
    Route::get('reports/monthly', [Admin\ReportController::class, 'monthly'])->name('reports.monthly');
    Route::get('reports/weekly', [Admin\ReportController::class, 'weekly'])->name('reports.weekly');

    // Manual Booking (Pesanan Loket)
    Route::get('manual-booking', [Admin\ManualBookingController::class, 'index'])->name('manual-booking.index');
    Route::get('manual-booking/schedules', [Admin\ManualBookingController::class, 'getSchedules'])->name('manual-booking.schedules');
    Route::get('manual-booking/schedules/{schedule}/seats', [Admin\ManualBookingController::class, 'getSeats'])->name('manual-booking.seats');
    Route::post('manual-booking/store', [Admin\ManualBookingController::class, 'store'])->name('manual-booking.store');

    // Data Transaksi
    Route::post('bookings/{booking}/approve', [Admin\BookingController::class, 'approve'])->name('bookings.approve');
    Route::post('bookings/{booking}/reject', [Admin\BookingController::class, 'reject'])->name('bookings.reject');
    Route::post('bookings/{booking}/cancel', [Admin\BookingController::class, 'cancel'])->name('bookings.cancel');
    Route::get('bookings/{booking}/ticket', [Admin\BookingController::class, 'ticket'])->name('bookings.ticket');
    Route::resource('bookings', Admin\BookingController::class)->only(['index', 'show', 'destroy']);

    // Manajemen User & Password Helper
    Route::post('users/{user}/reset-password', [Admin\UserController::class, 'resetPassword'])->name('users.reset-password');
    Route::resource('users', Admin\UserController::class)->only(['index', 'show', 'destroy']);

    Route::patch('feedbacks/{feedback}/read', [Admin\FeedbackController::class, 'markAsRead'])->name('feedbacks.read');
    Route::resource('feedbacks', Admin\FeedbackController::class)->only(['index', 'show', 'destroy']);
});
