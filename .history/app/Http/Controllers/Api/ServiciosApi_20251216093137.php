<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\ModeloServicio;
use App\Models\ModeloRecargaCombustible;
use App\Models\ModeloLimpieza;
use App\Models\ModeloMantenimiento;
use App\Models\ModeloMantenimientoIncidencia;
use Illuminate\Support\Facades\DB;

class ServiciosApi extends Controller
{
    public function consultarServicios()
    {
        $servicios = ModeloServicio::all();

        if (!$servicios)
        {
            return response()->json([ "error" => "No hay servicios que mostrar" ]);
        }

        return response()->json($servicios);
    }

    public function consultarServiciosDeUsuario(Request $request)
    {
        $solicitante = $request->idUsuario;

        $servicios = ModeloServicio::where("solicitante", $solicitante)->get();

        if (!$servicios)
        {
            return response()->json([ "error" => "No hay servicios que mostrar" ]);
        }

        return response()->json($servicios);
    }

    public function consultarEspecifico(Request $request)
    {
        $idServicio = $request->idServicio;

        $servicios = ModeloServicio::where("idServicio", $idServicio)->first();

        if (!$servicios)
        {
            return response()->json([ "error" => "No hay servicios que mostrar" ]);
        }

        return response()->json($servicios);
    }

    public function registrarNuevoServicio(Request $request)
    {
        $validador = Validator::make($request->all(), [
            "tipo_servicio" => "required",
            "solicitante" => "required",
            "vehiculo" => "required",
            "motivo" => "required"
        ]);

        if($validador->fails()){
            return response()->json(['mensaje' => 'Error en los datos ingresados'], 400);
        }

        $servicio = new ModeloServicio();
        $servicio->tipo_servicio = $request->tipo_servicio;
        $servicio->solicitante = $request->solicitante;
        $servicio->vehiculo = $request->vehiculo;
        $servicio->motivo = $request->motivo;
        $servicio->estatus = "Revision";
        $servicio->save();

        if (!$servicio){
            return response()->json([ "error" => "ocurrio un error al crear el registro de servicio" ]);
        } else {
            return response()->json([
                "idServicio" => $servicio->idServicio,
                "tipo_servicio" => $servicio->tipo_servicio,
                "solicitante" => $servicio->solicitante,
                "vehiculo" => $servicio->vehiculo,
                "motivo" => $servicio->motivo
            ]);
        }
    }

    public function cambiarEstatus(Request $request)
    {
        $validador = Validator::make($request->all(), [
            "responsable" => "required",
            "estatus" => "required",
            "fechaResponsable" => "required",
        ]);

        if($validador->fails()){
            return response()->json(['mensaje' => 'Error en los datos ingresados'], 400);
        }

        $idServicio = $request->id;

        $servicio = ModeloServicio::where("idServicio", $idServicio)->first();

        if(!$servicio){
            return response()->json([ "message" => "Peticion de servicio no encontrada" ], 404);
        }

        $servicio->responsable = $request->responsable;
        $servicio->estatus = $request->estatus;
        $servicio->fechaResponsable = $request->fechaResponsable;
        $servicio->save();

        return response()->json([ "message" => "estatus del servicio actualizado exitosamente" ]);
    }

    public function registrarLimpieza(Request $request)
    {
        $validador = Validator::make($request->all(), [
            "idServicio" => "required",
            "fechaLavado" => "required",
            "tipoPago" => "required",
            "montoPago" => "required",
            "folioFiscal" => "required",
            "fechaPago" => "required",
            "nombreProveedor" => "required"
        ]);

        if($validador->fails()){
            return response()->json(['mensaje' => 'Error en los datos ingresados'], 400);
        }

        DB::transaction(function () use ($request) {

        $recarga = new ModeloLimpieza();
        $recarga->idServicio = $request->idServicio;
        $recarga->fecha_lavado = $request->fechaLavado;
        $recarga->tipo_pago = $request->tipoPago;
        $recarga->proveedor = $request->nombreProveedor;
        $recarga->save();

        $idServicio = $request->idServicio;

        $servicio = ModeloServicio::where("idServicio", $idServicio)->first();

        if (!$servicio) {
            return response()->json([
            'error' => 'Servicio no encontrado'
            ], 404);
        }

        $servicio->folio_fiscal = $request->folioFiscal;
        $servicio->fecha_pago = $request->fechaPago;
        $servicio->monto = $request->montoPago;
        $servicio->estatus = "Finalizado";
        $servicio->save();

        });

        return response()->json([ "message" => "final del servicio registrado correctamente" ]);

    }

    public function registrarCombustible(Request $request)
    {
        $validador = Validator::make($request->all(), [
            "idServicio" => "required",
            "tipoCombustible" => "required",
            "montoSolicitado" => "required",
            "litrosRecargados" => "required",
            "pagadoEfectivo" => "required",
            "pagadoOtroMetodo" => "required"
        ]);

        if($validador->fails()){
            return response()->json(['mensaje' => 'Error en los datos ingresados'], 400);
        }

        $recarga = new ModeloRecargaCombustible();
        $recarga->idServicio = $request->idServicio;
        $recarga->tipoGasolina = $request->tipoCombustible;
        $recarga->montoSolicitado = $request->montoSolicitado;
        $recarga->litrosLlenados = $request->litrosRecargados;
        $recarga->montoPagEfectivo = $request->pagadoEfectivo;
        $recarga->montoPagOtro = $request->pagadoOtroMetodo;
        $recarga->save();

        return response()->json([
            'message' => 'recarga de combustible registrada correctamente'
        ]);
    }

    public function registrarMantenimiento(Request $request)
    {
        $validador = Validator::make($request->all(), [
            "idServicio" => "required",
            "kilometraje" => "required",
            "descripcion_servicio" => "required",
            "frecuencia" => "required",
            "fecha_mantenimiento" => "required",
            "proximo_servicio" => "required",
            "mecanico" => "required",
            "folioFiscal" => "required",
            "fechaPago" => "required",
            "montoPago" => "required"
        ]);

        if($validador->fails()){
            return response()->json(['mensaje' => 'Error en los datos ingresados'], 400);
        }

        DB::transaction(function () use ($request) {

            $mantenimiento = new ModeloMantenimiento();
            $mantenimiento->idServicio = $request->idServicio;
            $mantenimiento->kilometraje = $request->kilometraje;
            $mantenimiento->descripcion_servicio = $request->descripcion_servicio;
            $mantenimiento->frecuencia = $request->frecuencia;
            $mantenimiento->fecha_mantenimiento = $request->fecha_mantenimiento;
            $mantenimiento->proximo_servicio = $request->proximo_servicio;
            $mantenimiento->mecanico = $request->mecanico;
            $mantenimiento->save();

            $servicio = ModeloServicio::where("idServicio", $request->idServicio)->first();
            $servicio->folio_fiscal = $request->folioFiscal;
            $servicio->fecha_pago = $request->fechaPago;
            $servicio->monto = $request->montoPago;
            $servicio->estatus = "Finalizado";
            $servicio->save();
        });

    return response()->json([ "message" => "final del servicio registrado correctamente" ]);
    }

    public function registrarMantenimientoIncidencia(Request $request)
    {
        $validador = Validator::make($request->all(), [
            "idServicio" => "required",
            "kilometraje" => "required",
            "tipo_falla" => "required",
            "fecha_reparacion" => "required",
            "mecanico" => "required",
            "folioFiscal" => "required",
            "fechaPago" => "required",
            "montoPago" => "required",
        ]);

        if($validador->fails()){
            return response()->json(['mensaje' => 'Error en los datos ingresados'], 400);
        }

        DB::transaction(function () use ($request) {

            $mantenimiento = new ModeloMantenimientoIncidencia();
            $mantenimiento->idServicio = $request->idServicio;
            $mantenimiento->kilometraje = $request->kilometraje;
            $mantenimiento->tipo_falla = $request->tipo_falla;
            $mantenimiento->fecha_reparacion = $request->fecha_reparacion;
            $mantenimiento->mecanico = $request->mecanico;
            $mantenimiento->save();

            $servicio = ModeloServicio::where("idServicio", $request->idServicio)->first();
            $servicio->folio_fiscal = $request->folioFiscal;
            $servicio->fecha_pago = $request->fechaPago;
            $servicio->monto = $request->montoPago;
            $servicio->estatus = "Finalizado";
            $servicio->save();
        });

    return response()->json([ "message" => "final del servicio registrado correctamente" ]);
    }

    public function detallesLimpieza (Request $request)
    {
        $idServicio = $request->idServicio;

        $limpieza = ModeloLimpieza::select('fecha_lavado', 'tipo_pago', 'proveedor')->where('idServicio', $idServicio)->first();

        if (!$limpieza){
            return response()->json([ "error" => "error al obtener servicio" ]);
        }

        return response()-json($limpieza);
    }

    public function detallesMantenimiento (Request $request)
    {
        $idServicio = $request->idServicio;

        $mantenimiento = ModeloMantenimiento::select('kilometraje', 'descripcion_servicio', 'frecuencia', 'fecha_mantenimiento', 'proximo_servicio', 'mecanico')->where('idServicio', $idServicio)->first();

        if (!$mantenimiento){
            return response()->json([ "error" => "error al obtener servicio" ]);
        }

        return response()-json($mantenimiento);
    }

    public function detallesMantenimientoIncidencia (Request $request)
    {
        $idServicio = $request->idServicio;

        $mantenimiento = ModeloMantenimientoIncidencia::select('kilometraje', 'tipo_falla', 'fecha_reparacion', 'mecanico')->where('idServicio', $idServicio)->first();

        if (!$mantenimiento){
            return response()->json([ "error" => "error al obtener servicio" ]);
        }

        return response()-json($mantenimiento);
    }

    public function detallesRecarga (Request $request)
    {
        $idServicio = $request->idServicio;

        $recarga = ModeloRecargaCombustible::select('tipoGasolina', 'montoSolicitado', 'litrosLlenados', 'montoPagEfectivo', 'montoPagOtro')->where('idServicio', $idServicio)->first();

        if (!$recarga){
            return response()->json([ "error" => "error al obtener servicio" ]);
        }

        return response()-json($recarga);
    }

}
