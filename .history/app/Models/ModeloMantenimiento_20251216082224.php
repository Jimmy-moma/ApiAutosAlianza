<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModeloMantenimiento extends Model
{
    protected $table = "mantenimientosregular";

    protected $primaryKey = "idMantenimiento";

    protected $fillable = [
        'idServicio',
        'kilometraje',
        'descripcion_servicio',
        'frecuencia',
        'fecha_mantenimiento',
        'proximo_servicio',
        'mecanico'
    ];
}
