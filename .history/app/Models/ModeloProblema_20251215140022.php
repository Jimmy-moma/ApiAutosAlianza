<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ModeloProblema extends Model
{
    protected $table = "problemas";

    protected $primaryKey = "idProblema";

    protected $fillable = [
        'viaje',
        'conductor',
        'vehiculo',
        'problema',
        'medios'
    ];

    protected $casts = [
        'medios' => 'array',
    ];

    public function viaje()
{
    return $this->belongsTo(
        ModeloViaje::class,
        'viaje',
        'idViaje'
    );
}
}
