<?php

use App\Http\Controllers\Api\NotificacionesApi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UsuarioApi;
use App\Http\Controllers\Api\VehiculosApi;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/usuarios', [UsuarioApi::class, 'prueba']);
Route::post('/users', [UsuarioApi::class, 'registrarUsuario']);
Route::post('/users/login', [UsuarioApi::class, 'login']);
Route::get('/users/{id?}', [UsuarioApi::class, 'getUsuario']);
Route::put('/users/{id?}/edit', [UsuarioApi::class, 'updateUsuario']);
Route::post('/users/validatePassword', [UsuarioApi::class, 'passwordValidation']);
Route::put('/users/reactivar/{idUsuario?}', [UsuarioApi::class, 'reactivarUsuario']);
Route::put('/users/{id?}/delete', [UsuarioApi::class, 'eliminarUsuario']);

// Route::middleware(['jwt.auth'])->group(function () {
    // Route::post('/users/login', [UsuarioApi::class, 'login']);
// });

//Rutas para vehiculos
Route::get('/vehiculos', [VehiculosApi::class, 'getVehiculos']);
Route::post('/vehiculos', [VehiculosApi::class, 'registrarVehiculo']);
Route::put('/vehiculos/{id?}/delete', [VehiculosApi::class, 'eliminarVehiculo']);
Route::get('/vehiculos/libres', [VehiculosApi::class, 'getVehiculosLibres']);
Route::get('/vehiculos/{id?}', [VehiculosApi::class, 'getVehiculo']);
Route::put('/vehiculos/{id?}/edit', [VehiculosApi::class, 'actualizarVehiculo']);
Route::put('/vehiculos/{id?}/editarStatus', [VehiculosApi::class, 'editarEstatus']);
Route::put('/vehiculos/{id?}/kilometraje', [VehiculosApi::class, 'actualizarKilometraje']);
Route::put('/vehiculos/{id?}/kilometrajeReset', [VehiculosApi::class, 'resetearKilometraje']);


//Rutas para las notificaciones
Route::post('/notificaciones/{id?}/crear', [NotificacionesApi::class, 'crearNotificacion']);
Route::put('/notificaciones/porRol', [NotificacionesApi::class, 'notificacionPorRol']);
Route::get('/notificaciones/{idUsuario?}', [NotificacionesApi::class, 'getNotificaciones']);
Route::put('/notificaciones/leida', [NotificacionesApi::class, 'marcarNotificacionLeida']);
Route::put('/notificaciones/rolLeida', [NotificacionesApi::class, 'marcarNotificacionPorRolLeida']);
Route::put('/notificaciones/LeidasTodas', [NotificacionesApi::class, 'marcarTodasLasNotificacionesDelUsuario']);
