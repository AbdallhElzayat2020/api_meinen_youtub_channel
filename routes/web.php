<?php

use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\BrandController;
use App\Http\Controllers\Dashboard\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('admin.login.form');
});


/* ========== Auth Routes with Custom Logic ========== */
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

/* ========== Protected Routes  ========== */

Route::middleware(['auth', 'verified', 'role:admin'])->group(function () {


    // Dashboard Route
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');

    // Brands Routes
    Route::controller(BrandController::class)->name('brands.')->group(function () {

        Route::get('/all-brands', 'index')->name('index');

        Route::get('/create-brand', 'create')->name('create');
        Route::post('/create-brand', 'store')->name('store');
        Route::get('/edit-brand/{id}', 'edit')->name('edit');
        Route::put('/edit-brand/{id}', 'update')->name('update');
        Route::delete('/delete-brand/{id}', 'destroy')->name('destroy');
    });

    // Products Routes
    Route::resource('products', ProductController::class);
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
