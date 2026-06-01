<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\StripeController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\ContactoController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\GoogleReviewController;
use App\Http\Controllers\K9ScannerController;
use App\Http\Controllers\MascotaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\GoogleController;

Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');


Route::get('/auth/google', [GoogleController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);

Route::get('/resenas', [GoogleReviewController::class, 'index'])->name('resenas.index');
Route::get('/tienda', [ProductoController::class, 'index'])->name('tienda.index');

Route::get('/contacto', [ContactoController::class, 'form'])->name('contacto.form');
Route::post('/contacto', [ContactoController::class, 'enviar'])->name('contacto.enviar');

Route::get('/reservas/pago-exitoso', [ReservaController::class, 'pagoExitoso'])->name('reservas.pago.exitoso');

Route::get('/reservas/pago-confirmado', function () {
    return view('reservas.success');
})->name('reservas.success');

Route::get('/reservas', [ReservaController::class, 'index'])->name('reservas.index');
Route::get('/reservas/create', [ReservaController::class, 'create'])->name('reservas.create');
Route::post('/reservas', [ReservaController::class, 'store'])->name('reservas.store');
Route::get('/reservas/{reserva}', [ReservaController::class, 'show'])->name('reservas.show');
Route::get('/reservas/{reserva}/edit', [ReservaController::class, 'edit'])->name('reservas.edit');
Route::put('/reservas/{reserva}', [ReservaController::class, 'update'])->name('reservas.update');
//Route::delete('/reservas/{reserva}', [ReservaController::class, 'destroy'])->name('reservas.destroy');
//Route::put('/reservas/{reserva}/metodo-pago', [ReservaController::class, 'actualizarMetodoPago'])->name('reservas.metodo_pago.update');
//Route::post('/reservas/{reserva}/checkout', [ReservaController::class, 'checkout'])->name('reservas.checkout');

Route::middleware(['auth', 'verified'])->group(function () {

    // K9 Scanner (protegido)
    Route::get('/k9scanner', [K9ScannerController::class, 'index'])->name('k9scanner.index');
    Route::post('/k9scanner/predict', [K9ScannerController::class, 'predict'])->name('k9scanner.predict');
    Route::post('/k9scanner/confirmar/{respuesta}', [K9ScannerController::class, 'confirmar'])->name('k9scanner.confirmar');
    Route::post('/k9scanner/corregir', [K9ScannerController::class, 'guardarCorreccion'])->name('k9scanner.guardarCorreccion');

    // Perfil Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Reservas (CRUD)


    // Mascotas
    Route::get('/mascotas/crear', [MascotaController::class, 'create'])->name('mascotas.index');
    Route::post('/mascotas', [MascotaController::class, 'store'])->name('mascotas.store');
    Route::get('/mascotas/galeria', [MascotaController::class, 'galeria'])->name('mascotas.galeria');
    Route::delete('/mascotas/{mascota}', [MascotaController::class, 'destroy'])->name('mascotas.destroy');

    Route::post('/reservas/{reserva}/confirmar', [ReservaController::class, 'confirmar'])->name('reservas.confirmar');

    // Logs
    Route::resource('logs', LogController::class)->only(['index', 'destroy']);

    // Actualizar reseñas (solo admins, opcional proteger más adelante)
    Route::post('/actualizar-resenas', [GoogleReviewController::class, 'actualizar'])->name('resenas.actualizar');
    //Route::post('/actualizar-resenas', [GoogleReviewController::class, 'actualizar'])->name('resenas.actualizar');

});



require __DIR__ . '/auth.php';
