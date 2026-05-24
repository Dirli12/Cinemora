<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\BookingController;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\AdminMovieController;
use App\Http\Controllers\Admin\AdminScheduleController;
use App\Http\Controllers\Admin\AdminStudioController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Petugas\PetugasDashboardController;
use App\Http\Controllers\Manager\ManagerDashboardController;

// =====================
// PUBLIC — User biasa
// =====================
Route::get('/', [MovieController::class, 'index'])->name('home');
Route::get('/movies/{movie}', [MovieController::class, 'show'])->name('movies.show');
Route::get('/search', [MovieController::class, 'search'])->name('movies.search');

// =====================
// USER biasa (harus login)
// =====================
Route::middleware(['auth'])->group(function () {

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Booking — static routes HARUS di atas dynamic routes
    Route::get('/booking/history', [BookingController::class, 'history'])->name('booking.history');
    Route::get('/booking/{schedule}', [BookingController::class, 'create'])->name('booking.create');
    Route::post('/booking/{schedule}', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/booking/{booking}/detail', [BookingController::class, 'detail'])->name('booking.detail');
    Route::post('/booking/{booking}/pay', [BookingController::class, 'pay'])->name('booking.pay');
    Route::delete('/booking/{booking}/cancel', [BookingController::class, 'cancel'])->name('booking.cancel');

    // Wishlist — removed
});

// =====================
// PETUGAS
// =====================
Route::middleware(['auth', 'role:petugas,admin'])->prefix('petugas')->name('petugas.')->group(function () {
    Route::get('/dashboard', [PetugasDashboardController::class, 'index'])->name('dashboard');
    Route::patch('/booking/{booking}/confirm', [PetugasDashboardController::class, 'confirm'])->name('booking.confirm');
    Route::patch('/booking/{booking}/checkin', [PetugasDashboardController::class, 'checkin'])->name('booking.checkin');
});

// =====================
// ADMIN
// =====================
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('movies', AdminMovieController::class);
    Route::post('movies/sync', [AdminMovieController::class, 'sync'])->name('movies.sync');
    Route::resource('schedules', AdminScheduleController::class);
    Route::resource('studios', AdminStudioController::class);
    Route::resource('users', AdminUserController::class);
});

// =====================
// MANAGER
// =====================
Route::middleware(['auth', 'role:manager,admin'])->prefix('manager')->name('manager.')->group(function () {
    Route::get('/dashboard', [ManagerDashboardController::class, 'index'])->name('dashboard');
});

require __DIR__.'/auth.php';



