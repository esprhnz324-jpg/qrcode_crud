<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StudentController;

// Route::get('/', function () {
//     return view('qrcode');
// });
Route::resource('products', ProductController::class);
Route::resource('students', StudentController::class);

