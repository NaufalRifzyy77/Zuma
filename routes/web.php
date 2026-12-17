<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use Illuminate\Support\Facades\Route;

// Session guard: allows immediate access on first load, enforces login after explicit logout
Route::middleware([])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', function (\Illuminate\Http\Request $request) {
        if ($request->session()->get('logged_out')) {
            return redirect()->route('login');
        }

        return app(DashboardController::class)->index($request);
    })->name('dashboard');

    Route::get('/dashboard', fn () => redirect()->route('dashboard'));

    Route::get('/barang', function (\Illuminate\Http\Request $request) {
        if ($request->session()->get('logged_out')) {
            return redirect()->route('login');
        }

        return app(BarangController::class)->index($request);
    })->name('barang.index');

    Route::post('/barang', [BarangController::class, 'store'])->name('barang.store');
    Route::put('/barang/{barang}', [BarangController::class, 'update'])->name('barang.update');
    Route::delete('/barang/{barang}', [BarangController::class, 'destroy'])->name('barang.destroy');

    Route::get('/kategori', function (\Illuminate\Http\Request $request) {
        if ($request->session()->get('logged_out')) {
            return redirect()->route('login');
        }

        return app(KategoriController::class)->index($request);
    })->name('kategori.index');

    Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
    Route::put('/kategori/{kategori}', [KategoriController::class, 'update'])->name('kategori.update');
    Route::delete('/kategori/{kategori}', [KategoriController::class, 'destroy'])->name('kategori.destroy');
});
