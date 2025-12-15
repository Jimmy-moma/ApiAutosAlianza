<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use app\Models\Usuario;
use app\Models\ModeloNotificacion;

class ModeloNotificacionesUsuario extends Model
{
    protected $table= 'notificaciones_usuarios';

 
    public function notificaciones(): HasMany
    {
        return $this->hasMany(ModeloNotificacion::class,'idNotificaciones', 'idUsuario');
    }

    public function usuario()
    {
        return $this->belongsTo(Usuario::class, 'usuario_id', 'idUsuario');
    }
}
