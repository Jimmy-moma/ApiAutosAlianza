<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Models\ModeloViaje;
use Exception;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Exceptions\JWTException;
use App\Models\Usuario;

class ViajesApi extends Controller
{


    //     public function prueba(){

    //     $usuarios = ModeloViaje::all();

    //     if($usuarios->isEmpty()){
    //         $data = [
    //             'message' => 'No se encontraron usuarios',
    //             'status' => 404,
    //         ];
    //         return response()->json($data, 404);
    //     }

    //     return response()->json($usuarios, 200); 
    // }
    public function obtenerViajes(Request $request){
        // $viajes = ModeloViaje::whereNotIn('estatus', ['Concluido', 'cancelado'])->get();
        try {
            $viajes = ModeloViaje::whereNotIn("estatus", ["cancelado", "Concluido"])->get();
        return response()->json($viajes, 200);
        }catch(Exception $e){
            return response()->json(['error' => 'Error al obtener los viajes'], 500);
        }

    }

    public function obtenerViajesInactivos(Request $request)
    {
        try{
            $viajes = ModeloViaje::whereIn("estatus", ["cancelado"])->get();
            return response()->json($viajes, 200);
        }catch(Exception $e){
            return response()->json(['error' => 'Error al obtener los viajes inactivos'], 500);
        }
        // $viajes = ModeloViaje::whereIn("estatus", ["cancelado"])->get();

        // if ($viajes->isEmpty()) {
        //     return response()->json(['message' => 'No se encontraron viajes inactivos'], 404);
        // } else {
        //     return response()->json($viajes, 200);
        // }
    }

    public function agregarViaje(Request $request)
    {
        try{
        $validador = Validator::make($request->all(), [
            'empleado' => 'required',
            'vehiculo' => 'required',
            'salida' => 'required',
            'destino' => 'required',
            'operacion' => 'required',
            'estatus' => 'required'
        ]);


        if($validador->fails()){
            return response()->json(['mensaje' => 'Error en los datos ingresados', 400]);
        }

        $viaje= new ModeloViaje();
        $viaje->empleado = $request->empleado;
        $viaje->vehiculo = $request->vehiculo;
        $viaje->salida = $request->salida;
        $viaje->destino = $request->destino;
        $viaje->operacion = $request->operacion;
        $viaje->estatus = $request->estatus;
        $viaje->save();              

            // $viaje = ModeloViaje::create([
            // 'empleado' => $request->empleado,
            // 'vehiculo' => $request->vehiculo,
            // 'salida' => $request->salida,
            // 'destino' => $request->destino,
            // 'operacion' => $request->operacion,
            // 'estatus' => $request->estatus,
            // ]);

            // dd($viaje);

            if(!$viaje){
                return response()->json(['error' => 'Error al crear el viaje'], 500);
            }

        return response()->json(['mensaje' => 'viaje registrado exitosamente', 201]);

        } catch (Exception $e) {
            return response()->json(['error' => 'Error al crear el viaje', $e], 500);
        }

    }

    public function editarViaje(Request $request){
        try{
            $validacion = Validator::make($request->all(), [
                "empleado" => "required", 
                "vehiculo" => "required", 
                "salida" => "required", 
                "destino" => "required", 
                "operacion" => "required", 
                "editadoPor" => "required", 
                 "fechaEdicion" => "required"
            ]);

            if($validacion->fails()){
                return response()->json(['mensaje' => 'Error en los datos ingresados', 400]);
            }

            $viaje = ModeloViaje::where("idViaje", $request->id)->first();
            // dd('1'.$viaje.' '.'2'.$request->idViaje);
            if($viaje){
                $viaje->empleado = $request->empleado;
                $viaje->vehiculo = $request->vehiculo;
                $viaje->salida = $request->salida;
                $viaje->destino = $request->destino;
                $viaje->operacion = $request->operacion;
                $viaje->editadoPor = $request->editadoPor;
                $viaje->fechaEdicion = $request->fechaEdicion;
                $viaje->save();

            return response()->json(['mensaje' => 'viaje editado exitosamente', 201]);

        }else{
            return response()->json(['error' => 'Viaje no encontrado'], 404);
        }

        }catch(Exception $e){
             return response()->json(['error' => 'Error al editar el viaje catch', $e], 500);
        }
    }

    public function viajesUsuario(Request $request)
    {
     $usuario = auth()->user(); // App\Models\Usuario

    if (!$usuario) {
        return response()->json(['error' => 'No autenticado'], 401);
    }

    $viajes = $usuario->viajeFKEmpleado()
        ->whereNotIn('estatus', ['cancelado', 'concluido'])
        ->get();

    return response()->json($viajes);
    }

    public function detallesViaje (Request $request)
    {
        $idViaje = $request->id;

        $viaje = ModeloViaje::with('problemas')
        ->where("idViaje", $idViaje)
        ->first();

        if (!$viaje){
            return response()->json(["error" => "Viaje no encontrado"], 404);
        }

        return response()->json([
            'idViaje' => $viaje->idViaje,
            'empleado' => $viaje->empleado,
            'vehiculo' => $viaje->vehiculo,
            'salida' => $viaje->salida,
            'destino' => $viaje->destino,
            'operacion' => $viaje->operacion,
            'estatus' => $viaje->estatus,
            'editadoPor' => $viaje->editadoPor,
            'fechaEdicion' => $viaje->fechaEdicion,
            'eliminadoPor' => $viaje->eliminadoPor,
            'fechaEliminacion' => $viaje->fechaEliminacion,
            "problemas" => $viaje->problemas
                ->map(fn ($p) => [
                    "idProblema" => $p->idProblema,
                    "problema" => $p->problema,
                    "medios" => $p->medos ?? [],
                ])
                ->values(),
        ]);
    }
 
    public function obtenerNoCancelados(Request $request)
    {
        $idViaje = $request->id;
        $viajes = ModeloViaje::where("idViaje", $idViaje)
        ->where("estatus", "<>", "cancelado")
        ->get();

        if(!$viajes){
             return response()->json(["error" => "error al obtener lista de viajes"]);
        }

    return response()->json($viajes);
    }

    public function cancelarViaje(Request $request)
    {
        $validacion = Validator::make($request->all(), [
            "eliminadoPor" => "required", 
            "fechaEliminacion" => "required", 
        ]);

        if($validacion->fails()){
            return response()->json(['mensaje' => 'Error en los datos ingresados', 400]);
        }

        $viaje = ModeloViaje::where("idViaje", $request->id)->first();
            // dd('1'.$viaje.' '.'2'.$request->idViaje);
            if($viaje){
                $viaje->estatus = "cancelado";
                $viaje->eliminadoPor = $request->eliminadoPor;
                $viaje->fechaEliminacion = $request->fechaEliminacion;
                $viaje->save();

                 return response()->json(['mensaje' => 'estatus de viaje editado exitosamente', 201]);
            }else{
                return response()->json(["message" => "Viaje no encontrado"]);
            }

    }

    public function cambiasEstadoViaje(Request $request)
    {
        $validacion = Validator::make($request->all(), [
            "estatus" => "required" 
        ]);

        if($validacion->fails()){
            return response()->json(['mensaje' => 'Error en los datos ingresados', 400]);
        }

        $viaje = ModeloViaje::where("idViaje", $request->id)->first();
            // dd('1'.$viaje.' '.'2'.$request->idViaje);
            if($viaje){
                $viaje->estatus = "cancelado";
                $viaje->eliminadoPor = $request->eliminadoPor;
                $viaje->fechaEliminacion = $request->fechaEliminacion;
                $viaje->save();

                 return response()->json(['mensaje' => 'estatus de viaje editado exitosamente', 201]);
            }else{
                return response()->json(["message" => "Viaje no encontrado"]);
            }

    }

}