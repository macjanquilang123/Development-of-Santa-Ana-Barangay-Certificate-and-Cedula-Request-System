<?php

use App\Http\Controllers\ProfileController;
use App\Models\Certificate;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Models\User;

/**
 *
 * * Routes related for profile updation
 *
 */
Route::middleware('auth')->group(function () {
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/account', function () {
        $user = User::findOrFail(Auth::id());
        return view('resident.account', ['imgSrc' => $user->image_path]);
    })->name('user-account');

    Route::get('/avatar', function () {
        $user = User::findOrFail(Auth::id());
        return view('resident.account', ['imgSrc' => $user->image_path]);
    })->name('change-avatar');

    Route::get('/password', function () {
        $user = User::findOrFail(Auth::id());
        return view('resident.account', ['imgSrc' => $user->image_path]);
    })->name('change-password');
});

/**
 *
 * * The file require below for separate routes based on feature and role
 *
 */
require __DIR__ . '/auth.php';
require __DIR__ . '/resident.php';
require __DIR__ . '/captain.php';
require __DIR__ . '/staff.php';

