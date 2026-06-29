<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KostController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\Admin\UserManagementController;

/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/
Route::get('/', [KostController::class, 'index']);

/*
|--------------------------------------------------------------------------
| CRUD KOST (WAJIB ADA)
|--------------------------------------------------------------------------
*/

Route::get('/kost/create', [KostController::class, 'create']);
Route::post('/kost', [KostController::class, 'store']);

Route::get('/kost/{id}', [KostController::class, 'show']);

Route::get('/kost/{id}/edit', [KostController::class, 'edit']);
Route::post('/kost/{id}/update', [KostController::class, 'update']);

Route::get('/kost/{id}/delete', [KostController::class, 'destroy']);

Route::resource('kost', KostController::class);

/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::get('/admin', [KostController::class, 'admin'])->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/admin/users', [UserManagementController::class, 'index'])->name('admin.users.index');
    Route::patch('/admin/users/{user}/role', [UserManagementController::class, 'updateRole'])->name('admin.users.role');
});

/*
|--------------------------------------------------------------------------
| DASHBOARD LARAVEL BREEZE
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->role === 'admin') {
        return view('dashboard.admin');
    }

    if ($user->role === 'owner') {
        return view('dashboard.owner');
    }

    return view('dashboard.customer');

})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| PROFILE (DEFAULT BREEZE)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    
});

/*
|--------------------------------------------------------------------------
| BOKING
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::post('/kost/{kost}/booking', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/my-booking', [BookingController::class, 'myBooking'])->name('booking.my');

    Route::get('/booking-masuk', [BookingController::class, 'incoming'])->name('booking.incoming');
Route::patch('/booking/{booking}/status', [BookingController::class, 'updateStatus'])->name('booking.status');
});

require __DIR__.'/auth.php';