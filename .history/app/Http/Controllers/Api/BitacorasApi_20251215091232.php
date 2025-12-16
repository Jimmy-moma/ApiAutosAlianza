<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BitacorasApi extends Controller
{
    public function consultarBitacoras()
    {
        $bitacoras = ModeloBitacoras::whereNotNull("horaEntrada");
    }
}
