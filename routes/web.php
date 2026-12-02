<?php

use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('admin.login.form');
});


Route::controller(DashboardController::class)
    ->group(function () {

        // Handle Login with custom Login
        Route::get('admin-login', 'showLoginForm')
            ->name('admin.login.form');

        Route::post('admin-login', [DashboardController::class, 'handleLogin'])
            ->name('admin.login');

        // Forget Password Routes

        Route::get('admin-forgot-password', 'showForgetForm')
            ->name('admin-forgot-password.show-form');

        Route::post('/admin-forget-password', 'handleForgetPassword')
            ->name('admin.forget.password.update');

        // Reset Password Routes
        Route::get('/admin-reset-password/{token}', 'handleResetPassword')
            ->name('admin.reset.password');

        Route::post('/admin-reset-password', 'updateResetPassword')
            ->name('admin.reset.password.update');
    });


Route::get('/dashboard', function () {
    return view('dashboard.pages.home');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
