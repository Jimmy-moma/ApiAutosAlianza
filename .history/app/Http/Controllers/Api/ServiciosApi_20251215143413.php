<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ServiciosApi extends Controller
{
    public function consultarServicios()
    {
        $servicios = ModeloServicio::all();
        
    }
}
