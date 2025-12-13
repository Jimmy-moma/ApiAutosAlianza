<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class ModeloViaje extends Model
{
    protected $table = 'viajesasignados';

    protected $primaryKey = 'idViaje';

    protected $fillable = [
        'empleado',
        'vehiculo',
        'salida',
        'destino',
        'operacion',
        'estatus',
        'editadoPor',
        'fechaEdicion',
        'eliminadoPor',
        'fechaEliminacion'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'idVehiculo', 'idUsuario');
    }

    public function problemas(): HasMany
    {
        return $this->hasMany(
            Problema::class,
            'viaje',     // FK en problemas
            'idViaje'    // PK en viajesasignados
        );
    }
}
