<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModeloMantenimientoIncidencia extends Model
{
    protected $table = "mantenimientoincidencia";

    protected $primaryKey = "idMantenimiento";

    protected $fillable = [
        'idServicio',
        'kilometraje',
        'tipo_falla',
        'fecha_reparacion',
        'mecanico'
    ];
}
