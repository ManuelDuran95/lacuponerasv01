<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicCuponController;
use App\Http\Controllers\Empresa\CuponController as EmpresaCuponController;
use App\Http\Controllers\Admin\CategoriaController as AdminCategoriaController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\CanjeController;

Route::get('/', fn() => view('public.home'))->name('home');
// Público
Route::get('/cupones', [PublicCuponController::class,'index'])->name('cupones.index');
Route::get('/cupones/{cupon:slug}', [PublicCuponController::class,'show'])->name('cupones.show');

Route::view('/dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Auth (USUARIO): Compras (throttle)
Route::middleware(['auth','role:USUARIO,ADMIN','throttle:compras'])->group(function () {
    Route::post('/compras', [CompraController::class,'store'])->name('compras.store');
    Route::get('/compras/{compra}', [CompraController::class,'show'])->name('compras.show');
});

// EMPRESA: Panel y CRUD de cupones (throttle canjes)
Route::middleware(['auth','role:EMPRESA,ADMIN'])->prefix('empresa')->name('empresa.')->group(function () {
    Route::resource('cupones', EmpresaCuponController::class)->parameters([
        'cupones' => 'cupone' // para resource singular/plural por defecto
    ]);
    Route::post('/canjes', [CanjeController::class,'store'])->middleware('throttle:canjes')->name('canjes.store');
});

// ADMIN
Route::middleware(['auth','role:ADMIN'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('categorias', AdminCategoriaController::class);
    // Podrías agregar: Route::resource('empresas', AdminEmpresaController::class); etc.
});
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
