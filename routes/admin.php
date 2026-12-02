<?php

use Illuminate\Support\Facades\Route;

Route::get('dashboard', function () {

    return response()->json(['message' => 'Dashboard route is working!']);

});
