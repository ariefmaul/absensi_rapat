<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('scan');
});

use App\Http\Controllers\ScanController;

Route::post('/scan', [ScanController::class, 'scan']);
Route::get('/history', [ScanController::class, 'history']);
Route::get('/absen/history', [ScanController::class, 'pageHistory']);
