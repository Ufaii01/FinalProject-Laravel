<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\BarangController as AdminBarangController;
use App\Http\Controllers\Admin\KategoriController as AdminKategoriController;
use App\Http\Controllers\User\BarangController as UserBarangController;
use App\Http\Controllers\User\FakturController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'isAdmin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('kategori', AdminKategoriController::class)->names('kategori');
    Route::resource('barang', AdminBarangController::class)->names('barang');
});

Route::middleware(['auth', 'isUser'])->prefix('user')->name('user.')->group(function () {

    // Katalog Barang
    Route::get('/barang', [UserBarangController::class, 'index'])->name('barang.index');
    Route::get('/barang/{barang}', [UserBarangController::class, 'show'])->name('barang.show');

    // Faktur
    Route::get('/faktur', [FakturController::class, 'index'])->name('faktur.index');
    Route::get('/faktur/checkout', [FakturController::class, 'checkout'])->name('faktur.checkout');
    Route::get('/faktur/history', [FakturController::class, 'history'])->name('faktur.history');
    Route::post('/faktur/store', [FakturController::class, 'store'])->name('faktur.store');
    Route::post('/faktur/add/{barang}', [FakturController::class, 'addToCart'])->name('faktur.add');
    Route::patch('/faktur/update/{key}', [FakturController::class, 'updateCart'])->name('faktur.update');
    Route::delete('/faktur/remove/{key}', [FakturController::class, 'removeFromCart'])->name('faktur.remove');
    Route::get('/faktur/print/{faktur}', [FakturController::class, 'print'])->name('faktur.print');
});