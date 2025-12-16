<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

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

        $servicios = ModeloServicios::where("solicitante", $solicitante);

        if (!$servicios)
        {
            return response()->json([ "error" => "No hay servicios que mostrar" ]);
        }

        return response()->json($servicios);
    }

    public function consultarEspecifico(Request $request)
    {
        $idServicio = $request->idServicio;

        $servicios = ModeloServicios::where("idServicio", $idServicio);

        if (!$servicios)
        {
            return response()->json([ "error" => "No hay servicios que mostrar" ]);
        }

        return response()->json($servicios);
    }

    public function registrarNuevoServicio(Request $request)
    {
        
    }
}
