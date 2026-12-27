<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TangazoController;
use App\Http\Controllers\OmbiController;
use App\Http\Controllers\TukioController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Admin\AdminController;

// ================= PUBLIC ROUTES =================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/matangazo', [TangazoController::class, 'index'])->name('matangazo');
Route::get('/maombi', [OmbiController::class, 'create'])->name('maombi');
Route::post('/maombi', [OmbiController::class, 'store'])->name('maombi.store');
Route::get('/calendar', [TukioController::class, 'index'])->name('calendar');

// ================= AUTH ROUTES =================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ================= ADMIN ROUTES =================
Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/', [AdminController::class, 'index'])->name('dashboard');

    // Fungu
    Route::get('/fungu', [AdminController::class, 'funguIndex'])->name('fungu');
    Route::post('/fungu', [AdminController::class, 'storeFungu'])->name('fungu.store');
    Route::delete('/fungu/{fungu}', [AdminController::class, 'destroyFungu'])->name('fungu.destroy');

    // Matangazo
    Route::get('/matangazo', [AdminController::class, 'tangazoIndex'])->name('matangazo');
    Route::post('/matangazo', [AdminController::class, 'storeTangazo'])->name('matangazo.store');
    Route::delete('/matangazo/{tangazo}', [AdminController::class, 'destroyTangazo'])->name('matangazo.destroy');

    // Maombi
    Route::get('/maombi', [AdminController::class, 'maombiIndex'])->name('maombi');
    Route::delete('/maombi/{ombi}', [AdminController::class, 'destroyOmbi'])->name('maombi.destroy');

    // Matukio
    Route::get('/tukio', [AdminController::class, 'tukioIndex'])->name('tukio');
    Route::post('/tukio', [AdminController::class, 'storeTukio'])->name('tukio.store');
    Route::delete('/tukio/{tukio}', [AdminController::class, 'destroyTukio'])->name('tukio.destroy');

    // Mipangilio (pamoja na kubadilisha password)
    Route::get('/mipangilio', [AdminController::class, 'mipangilioIndex'])->name('mipangilio');
    Route::put('/mipangilio', [AdminController::class, 'updateMipangilio'])->name('mipangilio.update');
    Route::put('/mipangilio/password', [AdminController::class, 'updatePassword'])->name('mipangilio.password');
});