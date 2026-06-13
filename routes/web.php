<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VisitorController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;

// ROUTE PENGUNJUNG
Route::get('/', [VisitorController::class, 'index']);
Route::get('/artikel/{id}', [VisitorController::class, 'detail']);

// ROUTE AUTH (LOGIN/LOGOUT)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'loginAction'])->name('login.action');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ROUTE ADMIN (DILINDUNGI SESSION)
Route::group(['middleware' => function ($request, $next) {
    if (!session()->has('penulis_id')) {
        return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
    }
    return $next($request);
}, 'prefix' => 'admin'], function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    Route::get('/artikel', [AdminController::class, 'indexArtikel'])->name('admin.artikel.index');
    Route::post('/artikel', [AdminController::class, 'storeArtikel'])->name('admin.artikel.store');
    Route::delete('/artikel/{id}', [AdminController::class, 'destroyArtikel'])->name('admin.artikel.destroy');
    Route::put('/artikel/{id}', [AdminController::class, 'updateArtikel'])->name('admin.artikel.update');

    Route::get('/kategori', [AdminController::class, 'indexKategori'])->name('admin.kategori.index');
    Route::post('/kategori', [AdminController::class, 'storeKategori'])->name('admin.kategori.store');
    Route::delete('/kategori/{id}', [AdminController::class, 'destroyKategori'])->name('admin.kategori.destroy');
    Route::put('/kategori/{id}', [AdminController::class, 'updateKategori'])->name('admin.kategori.update');

    Route::get('/penulis', [AdminController::class, 'indexPenulis'])->name('admin.penulis.index');
    Route::post('/penulis', [AdminController::class, 'storePenulis'])->name('admin.penulis.store');
    Route::delete('/penulis/{id}', [AdminController::class, 'destroyPenulis'])->name('admin.penulis.destroy');
    Route::put('/penulis/{id}', [AdminController::class, 'updatePenulis'])->name('admin.penulis.update');
});