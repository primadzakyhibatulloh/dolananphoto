<?php

use Illuminate\Support\Facades\Route;

// --- Controllers Umum & Auth ---
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;

// --- Controllers Customer ---
use App\Http\Controllers\Customer\ProfileController as CustomerProfileController;
use App\Http\Controllers\Customer\DashboardController as CustomerDashboardController;
use App\Http\Controllers\Customer\BookingController as CustomerBookingController;
use App\Http\Controllers\Customer\PekerjaRegisterController; 

// --- Controllers Pekerja ---
use App\Http\Controllers\Pekerja\PekerjaDashboardController;
use App\Http\Controllers\Pekerja\PekerjaProfileController;

// --- Controllers Admin ---
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\KelolaUserController;
use App\Http\Controllers\Admin\KelolaPekerjaController;
use App\Http\Controllers\Admin\KelolaVoucherController;
use App\Http\Controllers\Admin\KelolaBookingController;
use App\Http\Controllers\Admin\KelolaPaymentController;
use App\Http\Controllers\Admin\KelolaFeedbackController;
use App\Http\Controllers\Admin\KelolaLayananController; 
use App\Http\Controllers\Admin\KelolaKategoriFotoController;
use App\Http\Controllers\Admin\KelolaGaleriController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// --- PUBLIC / GUEST ROUTES ---
Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);

    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/', [LandingController::class, 'index'])->name('landing');

Route::get('/menunggu-verifikasi', function () {
    return view('menunggu-verifikasi'); 
})->name('menunggu.verifikasi');


// --- AUTHENTICATED ROUTES ---
Route::middleware(['auth'])->group(function () {
    
    // Pendaftaran Menjadi Pekerja (Bisa diakses user biasa yang ingin jadi mitra)
    Route::get('/register-pekerja', [PekerjaRegisterController::class, 'showForm'])->name('register.pekerja.form');
    Route::post('/register-pekerja', [PekerjaRegisterController::class, 'store'])->name('register.pekerja.store'); 
    
    // --- ROLE 1: CUSTOMER ---
    Route::prefix('customer')->middleware(['role:1'])->name('customer.')->group(function () {
        
        Route::get('/dashboard', [CustomerDashboardController::class, 'index'])->name('dashboard');
        
        // Booking Flow
        Route::get('/booking/create', [CustomerBookingController::class, 'create'])->name('booking.create');
        Route::post('/booking', [CustomerBookingController::class, 'store'])->name('booking.store');
        Route::get('/booking/success', [CustomerBookingController::class, 'paymentSuccess'])->name('booking.success');
        
        // Invoice & Voucher
        Route::get('/booking/{id}/invoice', [CustomerBookingController::class, 'showInvoice'])->name('booking.invoice');
        Route::post('/voucher/validate', [CustomerBookingController::class, 'validateVoucher'])->name('voucher.validate');
        
        // Profile
        Route::get('/profile', [CustomerProfileController::class, 'index'])->name('profile.index');
        Route::post('/profile/update', [CustomerProfileController::class, 'update'])->name('profile.update');
    });

    // --- ROLE 2: PEKERJA ---
    Route::prefix('pekerja')->middleware(['role:2'])->name('pekerja.')->group(function () {
        
        Route::get('/dashboard', [PekerjaDashboardController::class, 'index'])->name('dashboard');
        
        // Profile Pekerja (Portfolio, Bio, dll)
        Route::get('/profile', [PekerjaProfileController::class, 'edit'])->name('profile.edit');
        Route::post('/profile/update', [PekerjaProfileController::class, 'update'])->name('profile.update');
    });
});


// --- ROLE 3: ADMIN ROUTES ---
Route::prefix('admin')->middleware(['auth', 'role:3'])->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    
    // 1. Kelola Users (Customer)
    Route::resource('users', KelolaUserController::class);
    
    // 2. Kelola Pekerja & Verifikasi
    Route::resource('pekerja', KelolaPekerjaController::class);
    Route::post('pekerja/{pekerja}/verifikasi', [KelolaPekerjaController::class, 'verifikasi'])->name('pekerja.verifikasi');
    
    // 3. Kelola Voucher (Create, Edit, Update, Delete)
    Route::resource('vouchers', KelolaVoucherController::class);
    
    // 4. Kelola Booking
    Route::resource('bookings', KelolaBookingController::class)->except(['create', 'store']);
    
    // 5. Kelola Payments (Log Pembayaran)
    // Route khusus untuk Cetak PDF/Print Invoice (Ditaruh SEBELUM resource agar tidak tertimpa)
    Route::get('payments/{payment}/cetak-pdf', [KelolaPaymentController::class, 'cetakPdf'])->name('payments.cetak-pdf');
    Route::resource('payments', KelolaPaymentController::class)->except(['create', 'store']);
    
    // 6. Kelola Feedback
    // DIPERBARUI: Menggunakan except agar route 'edit' dan 'update' tersedia
    Route::resource('feedback', KelolaFeedbackController::class)->except(['create', 'store', 'show']);

    // 7. Master Data Lainnya
    Route::resource('layanans', KelolaLayananController::class);
    Route::resource('kategori-foto', KelolaKategoriFotoController::class);
    Route::resource('galeri', KelolaGaleriController::class);
});