<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BitacorasApi extends Controller
{
    public function consultarBitacoras()
    {
        $bitacoras = ModeloBitacoras::whereNotNull("horaEntrada");

        if ($bitacoras){
            return response()->json($bitacoras);
        } else {
            return responsa()->json([ "error" => "error al obtener usuario" ]);
        }
    }

    public function consultarBitacoraEspecifica(Request $request)
    {
        $idBitacora =$request->id;

        $bitacora = ModeloBitacoras::where("idBitacora", $idBitacora)->first();
    }
}
