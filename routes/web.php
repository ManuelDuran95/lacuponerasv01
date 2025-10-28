<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use App\Http\Controllers\PublicCuponController;
use App\Http\Controllers\Empresa\CuponController as EmpresaCuponController;
use App\Http\Controllers\Admin\CategoriaController as AdminCategoriaController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\CanjeController;
use App\Http\Middleware\RoleMiddleware;

// Importar el controlador EmpresaController
use App\Http\Controllers\EmpresaController;


// Rate limiters (definidos aquí para entorno Laravel 11/12 sin providers)
RateLimiter::for('compras', function (Request $request) {
    $userKey = optional($request->user())->id ?? $request->ip();
    $cuponId = $request->input('cupon_id') ?? 'na';
    return [
        Limit::perMinute(10)->by($userKey.'|cupon:'.$cuponId),
        Limit::perHour(30)->by($userKey),
    ];
});
RateLimiter::for('canjes', function (Request $request) {
    $userKey = optional($request->user())->id ?? $request->ip();
    $codigo  = $request->input('codigo') ?? 'na';
    return [
        Limit::perMinute(6)->by($userKey.'|codigo:'.$codigo),
        Limit::perHour(60)->by($userKey),
    ];
});

Route::get('/', fn() => view('public.home'))->name('home');
// Público
Route::get('/cupones', [PublicCuponController::class,'index'])->name('cupones.index');
Route::get('/cupones/{cupon:slug}', [PublicCuponController::class,'show'])->name('cupones.show');

Route::view('/dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Auth (USUARIO/EMPRESA): Compras
// GET protegidos por auth+role; throttle solo para POST (crear compra)
Route::middleware(['auth', 'role:USUARIO,EMPRESA,ADMIN'])->group(function () {
    Route::get('/compras', [CompraController::class, 'index'])->name('compras.index');
    Route::get('/compras/{compra}', [CompraController::class, 'show'])->name('compras.show');
});
Route::middleware(['auth', 'role:USUARIO,EMPRESA,ADMIN', 'throttle:compras'])->group(function () {
    Route::post('/compras', [CompraController::class, 'store'])->name('compras.store');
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

// ADMIN: Rutas para aprobar/rechazar empresas
// Rutas públicas
Route::get('/', function () {
    return view('welcome');
});

// Rutas de autenticación (si usas Laravel Breeze/Jetstream)
//Auth::routes();

// Rutas para administradores
Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::get('/empresas/pendientes', [EmpresaController::class, 'pendientes'])->name('admin.empresas.pendientes');
    Route::post('/empresas/{id}/aprobar', [EmpresaController::class, 'aprobar'])->name('admin.empresas.aprobar');
    Route::post('/empresas/{id}/rechazar', [EmpresaController::class, 'rechazar'])->name('admin.empresas.rechazar');
    Route::get('/empresas/{id}', [EmpresaController::class, 'show'])->name('admin.empresas.show');
});

// Ruta del dashboard principal
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');