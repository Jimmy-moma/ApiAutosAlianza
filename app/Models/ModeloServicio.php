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

    public function responsable()
    {
        return $this->belongsTo(
            Usuario::class, 
            "responsable",
            "idUsuario",
        );
    }

    public function solicitante()
    {
        return $this->belongsTo(
            Usuario::class, 
            "solicitante",
            "idUsuario",
        );
    }

    public function vehiculo()
    {
        return $this->belongsTo(
            ModeloVehiculo::class,
            "vehiculo",
            "idVehiculo"
        );
    }
}
