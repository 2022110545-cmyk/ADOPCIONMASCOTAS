<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdoptanteController;
use App\Http\Controllers\RefugioController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return redirect()->route(auth()->check() ? 'dashboard' : 'login');
})->name('home');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return match (auth()->user()->rol) {
            'Adoptante'     => redirect()->route('adoptante.catalogo'),
            'Refugio'       => redirect()->route('refugio.mascotas'),
            'Administrador' => redirect()->route('admin.solicitudes'),
            default         => view('dashboard'),
        };
    })->name('dashboard');

    Route::middleware(['role:Adoptante'])->group(function () {
        Route::get('/catalogo', [AdoptanteController::class, 'catalogo'])->name('adoptante.catalogo');
        Route::post('/mascotas/{mascota}/solicitar', [AdoptanteController::class, 'solicitar'])->name('adoptante.solicitar');
        Route::get('/mis-solicitudes', [AdoptanteController::class, 'misSolicitudes'])->name('adoptante.solicitudes');
    });

    Route::middleware(['role:Refugio'])->group(function () {
        Route::get('/refugio/mascotas', [RefugioController::class, 'mascotas'])->name('refugio.mascotas');
        Route::get('/refugio/registrar-mascota', [RefugioController::class, 'crearMascota'])->name('refugio.registrar');
        Route::post('/refugio/registrar-mascota', [RefugioController::class, 'guardarMascota'])->name('refugio.guardar'); 
        Route::get('/refugio/mascotas/{mascota}/editar', [RefugioController::class, 'editarMascota'])->name('refugio.editar');
        Route::put('/refugio/mascotas/{mascota}', [RefugioController::class, 'actualizarMascota'])->name('refugio.actualizar');
    });

    Route::middleware(['role:Administrador'])->group(function () {
        Route::get('/admin/solicitudes', [AdminController::class, 'solicitudes'])->name('admin.solicitudes');
        Route::post('/admin/solicitudes/{solicitud}/estado', [AdminController::class, 'cambiarEstado'])->name('admin.estado');
        Route::get('/admin/coordinar-visita', [AdminController::class, 'coordinarVisita'])->name('admin.coordinar');
        Route::post('/admin/coordinar-visita', [AdminController::class, 'guardarVisita'])->name('admin.visita.guardar');
    });
});

require __DIR__.'/settings.php';