<?php

use Illuminate\Support\Facades\Route;
// DÒNG QUAN TRỌNG NHẤT: Bạn phải có dòng này để Laravel biết VietQRController nằm ở đâu
use App\Http\Controllers\VietQRController;

Route::get('/', function () {
    return view('welcome');
});

// Dòng bạn vừa thêm
Route::get('/pay', [VietQRController::class, 'showPayment']);
Route::get('/dashboard', [VietQRController::class, 'dashboard']);
