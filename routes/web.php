<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ScanController;
use App\Http\Controllers\SiswaController;

// Login
Route::get('/', [AuthController::class, 'loginPage'])->name('login');
Route::get('/login', [AuthController::class, 'loginPage']);
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Scan tetap bebas
Route::get('/scan', function () {
    return view('scan');
});
Route::post('/scan', [ScanController::class, 'scan']);
// Route::get('/scan', [ScanController::class, 'scan']);
Route::get('/history', [ScanController::class, 'history']);

// Admin (protected)
Route::middleware(['admin'])->group(function () {

    Route::get('/admin', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/history', [AdminController::class, 'history'])->name('admin.history');

    // CRUD siswa
    Route::get('/admin/siswa', [SiswaController::class, 'index'])->name('siswa.index');
    Route::get('/admin/siswa/create', [SiswaController::class, 'create'])->name('siswa.create');
    Route::post('/admin/siswa/store', [SiswaController::class, 'store'])->name('siswa.store');
    Route::get('/admin/siswa/edit/{id}', [SiswaController::class, 'edit'])->name('siswa.edit');
    Route::post('/admin/siswa/update/{id}', [SiswaController::class, 'update'])->name('siswa.update');
    Route::get('/admin/siswa/delete/{id}', [SiswaController::class, 'destroy'])->name('siswa.destroy');



    // Import excel
    Route::post('/admin/siswa/import', [SiswaController::class, 'import'])->name('siswa.import');
});
