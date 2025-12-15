<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ModeloNotificacion extends Model
{
    protected $table = 'notificaciones';
    protected $fillable = [
      'titulo',
      'mensaje',
      'tipo',
      'origen',
      'activa',
      'creada_en',
      'referencia_id'      
    ];

    protected $primaryKey = 'idNotificaciones';


    // public function notificacionesUsuarios(): BelongsTo
    // {
    //     return $this->belongsTo(ModeloNotificacionesUsuario::class, 'idNotificaciones', 'idUsuario' );
    // }
}
