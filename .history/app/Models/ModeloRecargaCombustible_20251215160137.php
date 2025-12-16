<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModeloRecargaCombustible extends Model
{
    protected $table = 'recargar_combustible';

    protected $primaryKey = "idRecarga";

    protected $fillable = [
        'idServicio',
        'tipoGasolina',
        'montoSolicitado',
        'litrosLlenados',
        'montoPagEfectivo',
        'montoPagOtro',
    ];
}
