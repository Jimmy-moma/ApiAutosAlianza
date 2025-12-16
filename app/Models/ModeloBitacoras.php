<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Validator;

class ModeloBitacoras extends Model
{
    protected $table = "bitacoras";

    protected $primaryKey = "idBitacora";

    protected $fillable = [
        "viaje",
        "conductor",
        "vehiculo",
        "fecha",
        "horaSalida",
        "horaEntrada",
        "duracion_Recorrido",
        "actividad",
        "origen",
        "destino",
        "kilometrajeInicial",
        "kilometrajeError",
        "gasSalida",
        "gasError",
        "gasFinal",
        "Observaciones"
    ];

    public function viaje()
    {
        return $this->belongsTo(
            ModeloViaje::class, 
            "viaje",
            "idViaje",
        );
    }

    public function conductor()
    {
        return $this->belongsTo(
            Usuario::class, 
            "conductor",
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
