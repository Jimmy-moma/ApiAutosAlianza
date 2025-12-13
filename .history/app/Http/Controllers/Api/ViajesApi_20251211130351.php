<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ModeloViaje;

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
        $validador = Validador::make($request->all(), [
            'empleado' => 'required|string|max:255',
            'vehiculo' => 'required|string|max:255',
            'salida' => 'required|date',
            'destino' => 'required|string|max:255',
            'operacion' => 'required|string|max:255',
            'estatus' => 'required|string|max:50',
        ]);

        if($validador->fails()){
            $data = [
                'mensaje' => 'Error en los datos ingresados',
                'errores' => $validador->errors(),
                'status' => 400,
            ];
            return response()->json($data, 400);
        }

        try {
            $viaje = ModeloViaje::create([
            'empleado' => $request->empleado,
            'vehiculo' => $request->vehiculo,
            'salida' => $request->salida,
            'destino' => $request->destino,
            'operacion' => $request->operacion,
            'estatus' => $request->estatus,
            ]);

            if(!$viaje){
                return response()->json(['error' => 'Error al crear el viaje'], 500);
            }

            $data = [
            'mensaje' => 'viaje registrado exitosamente',
            'status' => 201,
        ];
        return response()->json($data, 201);

        } catch (Exception $e) {
            return response()->json(['error' => 'Error al crear el viaje'], 500);
        }




    }


}
