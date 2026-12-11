<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangKeluarController;
use App\Http\Controllers\BarangMasukController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VendorController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

// login
Route::get('/login', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout']);

// halaman yang harus login dulu
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // vendor
    Route::get('/vendor', [VendorController::class, 'index']);
    Route::get('/vendor/tambah', [VendorController::class, 'create']);
    Route::post('/vendor', [VendorController::class, 'store']);
    Route::get('/vendor/{id}/edit', [VendorController::class, 'edit']);
    Route::put('/vendor/{id}', [VendorController::class, 'update']);
    Route::delete('/vendor/{id}', [VendorController::class, 'destroy']);

    // produk
    Route::get('/produk', [ProdukController::class, 'index']);
    Route::get('/produk/tambah', [ProdukController::class, 'create']);
    Route::post('/produk', [ProdukController::class, 'store']);
    Route::get('/produk/{id}/edit', [ProdukController::class, 'edit']);
    Route::put('/produk/{id}', [ProdukController::class, 'update']);
    Route::delete('/produk/{id}', [ProdukController::class, 'destroy']);

    // barang masuk
    Route::get('/barang-masuk', [BarangMasukController::class, 'index']);
    Route::get('/barang-masuk/tambah', [BarangMasukController::class, 'create']);
    Route::post('/barang-masuk', [BarangMasukController::class, 'store']);
    Route::delete('/barang-masuk/{id}', [BarangMasukController::class, 'destroy']);

    // barang keluar
    Route::get('/barang-keluar', [BarangKeluarController::class, 'index']);
    Route::get('/barang-keluar/tambah', [BarangKeluarController::class, 'create']);
    Route::post('/barang-keluar', [BarangKeluarController::class, 'store']);
    Route::delete('/barang-keluar/{id}', [BarangKeluarController::class, 'destroy']);

    // laporan
    Route::get('/laporan', [LaporanController::class, 'index']);

    // user (khusus admin, dicek di controller)
    Route::get('/user', [UserController::class, 'index']);
    Route::get('/user/tambah', [UserController::class, 'create']);
    Route::post('/user', [UserController::class, 'store']);
    Route::get('/user/{id}/edit', [UserController::class, 'edit']);
    Route::put('/user/{id}', [UserController::class, 'update']);
    Route::delete('/user/{id}', [UserController::class, 'destroy']);
});
