<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UsuarioApi;
use App\Http\Controllers\Api\ViajesApi;
use App\Http\Controllers\Api\BitacorasApi;
use App\Http\Controllers\Api\ServiciosApi;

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

// Rutas de viajes
Route::get("/viajes", [ViajesApi::class, "obtenerViajes"]);
Route::get("/viajes/inactivos", [ViajesApi::class, "obtenerViajesInactivos"]);
Route::post('/viajes', [ViajesApi::class, 'agregarViaje']);
Route::put('/viajes/{id?}/edit', [ViajesApi::class, 'editarViaje']);
Route::get("/viajes/pendiente", [ViajesApi::class, "viajesUsuario"]);
Route::get("/viajes/{id?}/detalles", [ViajesApi::class, "detallesViaje"]);
Route::get("/viajes/{id?}", [ViajesApi::class, "obtenerNoCancelados"]);
Route::put('/viajes/{id?}/cancel', [ViajesApi::class, 'cancelarViaje']);
Route::put('/viajes/{id?}/changeStatus', [ViajesApi::class, 'cambiasEstadoViaje']);

//rutas de bitacoras
Route::get("/bitacoras", [BitacorasApi::class, "consultarBitacoras"]);
Route::get("/bitacoras/{id?}", [BitacorasApi::class, "consultarBitacoraEspecifica"]);
Route::post("/bitacoras", [BitacorasApi::class, "registrarBitacora"]);
Route::put("/bitacoras/edit", [BitacorasApi::class, "editarBitacora"]);
Route::get("/bitacoras/{vehiculo?}/vehiculo", [BitacorasApi::class, "revisarUltimoRegistroVehiculo"]);
Route::get("/bitacoras/{viaje?}/viaje", [BitacorasApi::class, "consultarPorViaje"]);
Route::post("/bitacoras/problema", [BitacorasApi::class, "agregarProblemas"]);

//rutas de servicios
Route::post("/servicios", [ServiciosApi::class, "registrarNuevoServicio"]);
Route::get("/servicios/{idUsuario?}", [ServiciosApi::class, "consultarServiciosDeUsuario"]);
Route::get("/servicios/servicios/{idServicio?}", [ServiciosApi::class, "consultarEspecifico"]);
Route::get("/servicios", [ServiciosApi::class, "consultarServicios"]);
Route::put("/servicios/{id?}/estatus", [ServiciosApi::class, "cambiarEstatus"]);
Route::put("/servicios/{id?}/abortar", [ServiciosApi::class, "cambiarEstatus"]);
Route::post("/servicios/recarga", [ServiciosApi::class, "registrarCombustible"]);
Route::post("/servicios/limpieza", [ServiciosApi::class, "registrarLimpieza"]);
Route::post("/servicios/mantenimiento", [ServiciosApi::class, "registrarMantenimiento"]);
Route::post("/servicios/mantenimientoIncidencia", [ServiciosApi::class, "registrarMantenimientoIncidencia"]);
Route::get("/servicios/limpieza/{idServicio?}", [ServiciosApi::class, "detallesLimpieza"]);
Route::get("/servicios/mantenimiento/{idServicio?}", [ServiciosApi::class, "detallesMantenimiento"]);
Route::get("/servicios/mantenimientoIncidencia/{idServicio?}", [ServiciosApi::class, "detallesMantenimientoIncidencia"]);
Route::get("/servicios/recarga/{idServicio?}", [ServiciosApi::class, "detallesRecarga"]);

// Route::middleware(['jwt.auth'])->group(function () {
    Route::post('/users/login', [UsuarioApi::class, 'login']);
// });