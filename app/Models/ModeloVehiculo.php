<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Casts\Attribute;

class ModeloVehiculo extends Model
{
    protected $table = 'vehiculos';


    protected $fillable = [
        'Vehiculo',
        'Placas',
        'Serie',
        'No_Inventario',
        'responsable',
        'kilometrajeLlegada',
        'gasLlegada',
        'Foto',
        'Estatus',
        'kilometrajeMantenimiento'
    ];

    public function vehiculo(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'idVehiculo', 'idUsuario' );
    }

        // Define la relación de Accessor
    protected function foto(): Attribute
    {
        return Attribute::make(
            get: fn (mixed $value, array $attributes) => base64_encode($value),
        );
    }

    protected $primaryKey = 'idVehiculo'; 
}
