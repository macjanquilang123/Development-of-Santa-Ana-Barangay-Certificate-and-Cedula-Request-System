<?php

use App\Http\Controllers\DashboardGenericController;
use App\Http\Controllers\Resident\CedulaController;
use App\Http\Controllers\Resident\CertificateController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

/**
 *
 * * The group function encapsulates all routes that are related to resident and set
 * * middlewares for the resident role.
 *
 */
Route::group(['prefix' => '/', 'middleware' => ['auth']], function () {
    Route::get('/dashboard', [DashboardGenericController::class, 'resident'])
        ->name('dashboard.resident');

    // Certificate related routes for resident role
    Route::prefix('certificates')->group(function () {
        Route::get('/', [CertificateController::class, 'index'])->name('certificates.table');

        Route::get('/{certificate}', [CertificateController::class, 'show'])->name('certificates.specific');

        Route::put('/{certificate}', [CertificateController::class, 'update'])->name('certificates.update');

        Route::get('/create', [CertificateController::class, 'create'])->name('certificates.form');

        Route::post('/', [CertificateController::class, 'store'])->name('certificates.submit');
    });

    // Cedula related routes for resident role
    Route::prefix('cedulas')->group(function () {
        Route::get('/', [CedulaController::class, 'index'])->name('cedula.table');

        Route::get('/{cedula}', [CedulaController::class, 'show'])->name('cedula.specific');

        Route::put('/{cedula}', [CedulaController::class, 'update'])->name('cedula.update');

        Route::post('/', [CedulaController::class, 'store'])->name('cedula.submit');
    });

    // Routes for searching feature
    Route::get('/search-cert', [CertificateController::class, 'search'])->name('res-search-cert');
    Route::get('/search-ced', [CedulaController::class, 'search'])->name('res-search-ced');
});
