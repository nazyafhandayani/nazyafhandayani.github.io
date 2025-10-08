<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DasborController;
use App\Http\Controllers\BandwithController;
use App\Http\Controllers\ApController;
use App\Http\Controllers\RealtimeController;
use App\Models\Bandwith;

Route::get('/', function () {
    return view('backend/page/login');
});
Route::get('/tes', function () {
    return view('tes');
});

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login-go', [AuthController::class, 'loginSubmit']);

Route::middleware(['auth'])->group(function () {
    Route::get('/dasbor', [DasborController::class, 'index']);
    Route::get('/logout', [AuthController::class, 'logout']);
});

//routing bandwith
Route::prefix('/bandwidth')->group(function () {
    Route::get('/', [BandwithController::class, 'index']);
    Route::get('/check', [BandwithController::class, 'check']);
    Route::post('/starts', [BandwithController::class, 'starts'])->name('bandwidth.starts');
    Route::get('/export', [BandwithController::class, 'export']);
});

//routing AP
Route::prefix('/ap')->group(function () {
    Route::get('/', [ApController::class, 'index']);
    Route::post('/save', [ApController::class, 'save']);
    Route::post('/update', [ApController::class, 'update']);
    Route::get('/delete/{id}', [ApController::class, 'delete']);
});

//routing AP
Route::prefix('/realtime')->group(function () {
    Route::get('/', [RealtimeController::class, 'index']);
});