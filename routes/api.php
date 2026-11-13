<?php

use App\Http\Controllers\Api\Admin\CategoryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth\AuthController;

/* ========= Public Auth Routes ========= */
Route::prefix('auth')->group(function () {


    Route::post('/login', [AuthController::class, 'login'])->name('login');

});


/* ========= Authenticated Auth Routes ========= */


Route::prefix('admin')->middleware(['api:admin', 'auth:sanctum'])->group(function () {

    Route::prefix('all-categories')->group(function () {


        Route::get('/', [CategoryController::class, 'index'])
            ->name('category.get');


        Route::post('create', [CategoryController::class, 'store'])
            ->name('category.store');

    });


    Route::get('/dashboard', function () {
        return response()->json(['message' => 'Admin dashboard route is working!']);
    });

});


Route::get('/user', function () {

    return response()->json(['message' => 'User route is working!']);

});
