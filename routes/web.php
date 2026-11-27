<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\AdminController;
use App\Http\Middleware\AdminAuth;

// 1. ROUTE AWAM - PERMOHONAN
Route::get('/', [ApplicationController::class, 'create'])->name('applications.create');
Route::post('/apply', [ApplicationController::class, 'store'])->name('applications.store');
Route::get('/summary/{reference_no}', [ApplicationController::class, 'summary'])->name('applications.summary');

// 2. ROUTE AWAM - SEMAKAN STATUS (DITUKAR KE GET SUPAYA BEBAS RALAT 419)
Route::get('/semak', [ApplicationController::class, 'showCheckStatusForm'])->name('status.check');
Route::get('/semak/proses', [ApplicationController::class, 'processCheckStatus'])->name('status.process');

// 3. ROUTE LOG MASUK & LOG KELUAR ADMIN (WITH THROTTLE)
Route::get('/admin/login', [AdminController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('admin.login.submit');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

// 4. ROUTE PANEL ADMIN DIKUNCI (PERLU LOG MASUK)
Route::middleware([AdminAuth::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // PENGURUSAN PERMOHONAN (LETAKKAN ROUTE STATIK SEBELUM {id})
    Route::get('/applications', [AdminController::class, 'index'])->name('applications');
    Route::post('/applications/print-selected', [AdminController::class, 'printSelected'])->name('applications.print_selected');
    Route::get('/applications/export-pos', [AdminController::class, 'exportPosCsv'])->name('applications.export_pos');
    Route::get('/applications/{id}', [AdminController::class, 'show'])->name('applications.show');
    Route::post('/applications/update/{id}', [AdminController::class, 'updateStatus'])->name('updateStatus');

    // HALAMAN UTAMA TETAPAN
    Route::get('/settings', [AdminController::class, 'settingsIndex'])->name('settings.index');

    // SUB-MENU TETAPAN: PENGURUSAN ADMIN & PERANAN
    Route::get('/settings/users', [AdminController::class, 'userManagement'])->name('settings.users');
    Route::post('/settings/users/store', [AdminController::class, 'storeUser'])->name('settings.users.store');
    Route::post('/settings/users/update/{id}', [AdminController::class, 'updateUser'])->name('settings.users.update');
    Route::delete('/settings/users/delete/{id}', [AdminController::class, 'deleteUser'])->name('settings.users.delete');

    // TETAPAN PROFIL (AKSES SEMUA ADMIN)
    Route::get('/settings/profile', [AdminController::class, 'profileIndex'])->name('settings.profile');
    Route::post('/settings/profile/update', [AdminController::class, 'updateProfile'])->name('settings.profile.update');

    // TETAPAN YURAN & CAS POS (SUPER ADMIN SAHAJA)
    Route::get('/settings/fees', [AdminController::class, 'feesIndex'])->name('settings.fees');
    Route::post('/settings/fees/update', [AdminController::class, 'updateFees'])->name('settings.fees.update');
});