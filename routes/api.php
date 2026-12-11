<?php

use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\ProductController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DashboardController;

/* ========= Public Auth Routes ========= */


Route::controller(AuthController::class)->group(function () {

    Route::post('register', 'register')->name('register');
    Route::post('login', 'login')->name('login');

});

Route::controller(DashboardController::class)->group(function () {

// show products in homePage
    Route::get('/all-products', 'index')->name('all-products.index');
    Route::get('/all-brands', 'all_brands')->name('all-brands.index');

    Route::get('/brand/{brand_slug}', 'get_brand')->name('brand.show');

    Route::get('product-brand/{brand_slug}', 'show_products_by_brand')->name('product.brand.show');

    Route::get('product/{slug}', 'show_product')->name('product.show');

    Route::get('search-filter/{filter}', 'filter_products')->name('product.filter');
});


/* ========= Authenticated Auth Routes ========= */

// Route::get('settings-all', SettingController::class);
//
//
// Route::get('/user', function () {
//
//    return response()->json(['message' => 'User route is working!']);
//
// });

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {

//    Route::apiResource('products', ProductController::class);


});


Route::get('/user', function () {
    return response()->json(['message' => 'User route is working!']);
});
