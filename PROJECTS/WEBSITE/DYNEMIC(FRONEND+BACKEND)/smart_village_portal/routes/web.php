<?php


use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SchemeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('user.schemes'); // ✅ Make sure welcome.blade.php exists
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [UserController::class, 'dashboard']);
    Route::get('/schemes', [SchemeController::class, 'index']);
});

Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard']);
    Route::get('/schemes/create', [SchemeController::class, 'create']);
    Route::post('/schemes', [SchemeController::class, 'store']);
});
