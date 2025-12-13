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
        // limpia token como siempre
        $token = $request->bearerToken();
        $token = trim($token, "\"' \n\r\t");

        // 1. payload
        $payload = JWTAuth::setToken($token)->getPayload()->toArray();
        dd($payload['sub']);
        // 2. usuario con jwt-auth (lo que falla)
        $user_authenticate = JWTAuth::setToken($token)->authenticate(); // puede ser null

        // 3. toUser() (otra forma que usa el paquete)
        $user_toUser = JWTAuth::setToken($token)->toUser(); // puede ser null o modelo

        // 4. búsqueda manual por sub
        $id = $payload['sub'] ?? null;
        $user_find = $id ? \App\Models\User::find($id) : null;

        // 5. información del modelo encontrado (si hay uno)
        $info = null;
        if ($user_find) {
            $info = [
                'getKey' => $user_find->getKey(),
                'primaryKey' => $user_find->getKeyName(),
                'authIdentifierName' => $user_find->getAuthIdentifierName(),
                'jwtIdentifier' => method_exists($user_find,'getJWTIdentifier') ? $user_find->getJWTIdentifier() : null,
            ];
        }

        dd(compact('payload','user_authenticate','user_toUser','user_find','info'));
    }
}
