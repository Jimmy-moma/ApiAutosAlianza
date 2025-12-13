<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class ModeloViaje extends Model
{
    protected $table = 'viajesasignados';

    protected $fillable = [
        'Vehiculo',
        'descripcion',
        'duracion',
        'precio',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'idVehiculo', 'idUsuario');
    }
}
