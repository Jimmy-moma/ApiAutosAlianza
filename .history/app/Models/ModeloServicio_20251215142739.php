<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModeloServicio extends Model
{
    protected $table = "serviciosvehiculos";

    protected $primaryKey = "idServicio";

    protected $fillable = [
        "tipo_servicio",
        "responsable",
        "fechaResponsable",
        "aborto",
        "fechaAborto",
        "solicitante",
        "vehiculo",
        "motivo",
        "folio_fiscal",
        "fecha_pago",
        "monto",
        "estatus",
    ];
}
