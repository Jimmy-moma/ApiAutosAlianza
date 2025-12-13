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
        $viajes = ModeloViaje::all();
        dd($viajes);

        if ($viajes->isEmpty())
        {
            return response()->json(['message' => 'No se encontraron viajes disponibles'], 404);
        } else {
            return response()->json ($viajes, 200);
        }
    }

    public function obtenerViajesInactivos(Request $request)
    {
        $viajes = ModeloViaje::whereIn("estatus", ["cancelado"])->get();

        if ($viajes->isEmpty()) {
            return response()->json(['message' => 'No se encontraron viajes inactivos'], 404);
        } else {
            return response()->json($viajes, 200);
        }
    }

    


}
