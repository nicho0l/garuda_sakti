<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\PromoController;
use App\Http\Controllers\SettingController;
use App\Models\Booking;
use App\Models\Service;
use App\Models\Promo;
use App\Models\Setting;
use App\Models\User;

// Route Halaman Utama / Landing Page (Mengambil data layanan, promo & pengaturan dari database)
Route::get('/', function () {
    $services = Service::latest()->get();
    $promos = Promo::latest()->get();
    $setting = Setting::first();

    return view('welcome', compact('services', 'promos', 'setting'));
});

// Route Halaman Booking Khusus (Kalender & Slot Jam)
Route::get('/booking', [BookingController::class, 'create'])->name('booking.create');
Route::get('/booking/slots', [BookingController::class, 'bookedSlots'])->name('booking.slots');
Route::get('/live-queue', [BookingController::class, 'liveQueue'])->name('live.queue');

// Route Simpan Booking Servis ke Database
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');

// Route Halaman Profil (logins.blade.php) - Khusus User Login
Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfileController::class, 'index'])->name('profil');
    Route::post('/profil/update', [ProfileController::class, 'updateProfile'])->name('profil.update');
    Route::post('/profil/avatar', [ProfileController::class, 'updateAvatar'])->name('profil.avatar');
    Route::post('/profil/vehicle', [ProfileController::class, 'storeVehicle'])->name('profil.vehicle.store');
    Route::post('/profil/vehicle/{id}/default', [ProfileController::class, 'setDefaultVehicle'])->name('profil.vehicle.default');
    Route::delete('/profil/vehicle/{id}', [ProfileController::class, 'destroyVehicle'])->name('profil.vehicle.destroy');
});

// Route Dashboard Admin (Mengambil data nyata dari database)
Route::get('/admin/dashboard', function () {
    if (!Auth::check() || Auth::user()->role !== 'admin') {
        return redirect('/')->with('error', 'Akses ditolak! Anda bukan Admin.');
    }
    $bookings = Booking::latest()->get();
    $queueBookings = Booking::whereIn('status', ['antre', 'dikerjakan'])->latest()->get();
    $customers = User::where('role', 'pelanggan')->withCount(['vehicles', 'bookings'])->latest()->get();
    $totalCustomers = $customers->count();
    $pendingCount = Booking::where('status', 'menunggu')->count();
    $activeQueueCount = $queueBookings->count();
    $completedBookings = Booking::where('status', 'selesai')->latest()->get();
    $totalRevenue = Booking::where('payment_status', 'lunas')->sum('total_price');
    $services = Service::latest()->get();
    $promos = Promo::latest()->get();
    $setting = Setting::first();

    return view('admin.dashboard', compact('bookings', 'queueBookings', 'customers', 'totalCustomers', 'pendingCount', 'activeQueueCount', 'completedBookings', 'totalRevenue', 'services', 'promos', 'setting'));
})->name('admin.dashboard');

// Route Admin Update Status Booking
Route::post('/admin/booking/{id}/status', [BookingController::class, 'updateStatus'])->name('admin.booking.status');

// Route Admin Update Pembayaran
Route::post('/admin/booking/{id}/payment', [BookingController::class, 'updatePayment'])->name('admin.booking.payment');

// Route Cetak Invoice Continuous Form (9.5" x 5.5") - pastikan tidak ter-cache
Route::get('/admin/booking/{id}/invoice', function ($id) {
    if (!Auth::check() || Auth::user()->role !== 'admin') {
        return redirect('/')->with('error', 'Akses ditolak!');
    }
    $booking = Booking::findOrFail($id);
    $setting = Setting::first();

    return view('admin.invoice_continuous', compact('booking', 'setting'));
})->name('admin.booking.invoice');

// Route Admin Kelola Layanan (CRUD)
Route::post('/admin/services', [ServiceController::class, 'store'])->name('admin.services.store');
Route::delete('/admin/services/{id}', [ServiceController::class, 'destroy'])->name('admin.services.destroy');

// Route Admin Kelola Promo (CRUD)
Route::post('/admin/promos', [PromoController::class, 'store'])->name('admin.promos.store');
Route::delete('/admin/promos/{id}', [PromoController::class, 'destroy'])->name('admin.promos.destroy');

// Route Admin Pengaturan Bengkel
Route::post('/admin/settings', [SettingController::class, 'update'])->name('admin.settings.update');

// Route Autentikasi
Route::post('/register', [AuthController::class, 'register'])->name('register');
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');