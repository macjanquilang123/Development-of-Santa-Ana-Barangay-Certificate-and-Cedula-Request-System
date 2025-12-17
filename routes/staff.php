<?php

use App\Http\Controllers\DashboardGenericController;
use App\Http\Controllers\Staff\AnnouncementController;
use App\Http\Controllers\Staff\CedulaController;
use App\Http\Controllers\Staff\CertificateController;
use Illuminate\Support\Facades\Route;

/**
 *
 * * The group function encapsulates all routes that are related to staff and set
 * * middlewares for the staff role.
 *
 */
Route::group(['prefix' => '/staff', 'middleware' => ['auth', 'staff']], function () {
    Route::get('/dashboard', [DashboardGenericController::class, 'staff'])
        ->name('dashboard.staff');

    // Certificate related routes for staff role
    Route::prefix('certificates')->group(function () {
        Route::get('/', [CertificateController::class, 'index'])->name('staff.certificates.table');

        Route::put('/status/{id}', [CertificateController::class, 'update'])->name('cert.status.update');

        Route::get('/{certificate}', [CertificateController::class, 'show'])->name('staff.certificates.specific');

        Route::get('/download/{file}', [CertificateController::class, 'download'])->name('clearance.download');

        Route::delete('/{certificate}', [CertificateController::class, 'destroy'])->name('staff.certificates.delete');

        Route::get('/{certificate}/print', [CertificateController::class, 'print'])->name('staff.certificates.print');
    });

    // Cedula related routes for staff role
    Route::prefix('cedulas')->group(function () {
        Route::get('/', [CedulaController::class, 'index'])->name('staff.cedulas.table');

        Route::put('/status/{id}', [CedulaController::class, 'update'])->name('ced.status.update');

        Route::get('/{cedula}', [CedulaController::class, 'show'])->name('staff.cedulas.specific');

        Route::delete('/{cedula}', [CedulaController::class, 'destroy'])->name('staff.cedulas.delete');

        Route::get('/{cedula}/print', [CedulaController::class, 'print'])->name('staff.cedulas.print');
    });

    // Announcement related routes for staff role
    Route::prefix('announcements')->group(function () {
        Route::get('/', [AnnouncementController::class, 'index'])->name('staff.announcements.slide');

        Route::delete('/{announcement}', [AnnouncementController::class, 'destroy'])->name('staff.announcements.delete');

        Route::get('/create', [AnnouncementController::class, 'create'])->name('staff.announcements.form');

        Route::post('/', [AnnouncementController::class, 'store'])->name('staff.announcements.submit');
    });

    // Routes for searching feature
    Route::get('/search-cert', [CertificateController::class, 'search'])->name('staff-search-cert');
    Route::get('/search-ced', [CedulaController::class, 'search'])->name('staff-search-ced');
});
