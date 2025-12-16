<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModeloLimpieza extends Model
{
     protected $table = 'limpieza';

    protected $primaryKey = "idLimpieza";

    protected $fillable = [
        'idServicio',
        'fecha_lavado',
        'tipo_pago',
        'proveedor'
    ];
}
