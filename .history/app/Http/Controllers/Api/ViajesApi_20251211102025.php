<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ViajesApi extends Controller
{
    public function obtenerViajes(Request $request){

        $viajes = ModeloViaje::whereNotIn('estatus', ['Concluido', 'cancelado'])->get();
    }
}
