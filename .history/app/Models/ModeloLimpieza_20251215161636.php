<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModeloLimpieza extends Model
{
     protected $table = 'recargar_combustible';

    protected $primaryKey = "idRecarga";

    protected $fillable = [
        'idServicio',
        'fecha_lavado',
        'tipo_pago',
        'proveedor'
    ];
}
