<?php

use App\Http\Controllers\Captain\AnnouncementController;
use App\Http\Controllers\Captain\CedulaController;
use App\Http\Controllers\Captain\CertificateController;
use App\Http\Controllers\Captain\StaffController;
use App\Http\Controllers\DashboardGenericController;
use Illuminate\Support\Facades\Route;

/**
 *
 * * The group function encapsulates all routes that are related to captain and set
 * * middlewares for the captain role.
 *
 */
Route::group(['prefix' => '/captain', 'middleware' => ['auth', 'captain']], function () {
    Route::get('/dashboard', [DashboardGenericController::class, 'captain'])
        ->name('dashboard.captain');

    // Certificate related routes for captain role
    Route::prefix('certificates')->group(function () {
        Route::get('/', [CertificateController::class, 'index'])->name('captain.certificates.table');

        Route::get('/{certificate}', [CertificateController::class, 'show'])->name('captain.certificates.specific');
    });

    // Cedula related routes for captain role
    Route::prefix('cedulas')->group(function () {
        Route::get('/', [CedulaController::class, 'index'])->name('captain.cedula.table');

        Route::get('/{cedula}', [CedulaController::class, 'show'])->name('captain.cedula.specific');
    });

    // Staff related routes for captain role
    Route::prefix('staffs')->group(function () {
        Route::get('/', [StaffController::class, 'index'])->name('captain.staff.table');

        Route::delete('/{staff}', [StaffController::class, 'destroy'])->name('captain.staff.delete');

        Route::post('/', [StaffController::class, 'store'])->name('captain.staff.submit');
    });

    // Announcement related routes for captain role
    Route::prefix('announcements')->group(function () {
        Route::get('/', [AnnouncementController::class, 'index'])->name('captain.announcements.slide');

        Route::delete('/{announcement}', [AnnouncementController::class, 'destroy'])->name('captain.announcements.delete');

        Route::post('/', [AnnouncementController::class, 'store'])->name('captain.announcements.submit');
    });

    // Routes for searching feature
    Route::get('/search-cert', [CertificateController::class, 'search'])->name('cap-search-cert');
    Route::get('/search-ced', [CedulaController::class, 'search'])->name('cap-search-ced');
    Route::get('/search-staff', [StaffController::class, 'search'])->name('cap-search-staff');
});
