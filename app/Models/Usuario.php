<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Contracts\Auth\Authenticatable as AuthenticatableContract;
use Illuminate\Notifications\Notifiable;
use Illuminate\Auth\Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\ModeloNotificacionesUsuario;
use App\Models\ModeloVehiculo;

class Usuario extends Model implements AuthenticatableContract, JWTSubject
{
    use Notifiable, Authenticatable;
    protected $table = 'usuarios';

    protected $fillable = [
        'Vehiculo',
        'Nombre',
        'Correo_Electronico',
        'Contraseña',
        'Rol',
        'VencimientoLicencia',
        'LicenciaConducir',
        'estatus',
        'ViajeroRecurrente',
        'pushToken'
    ];

    protected function casts(): array
    {
        return [
            'Contraseña' => 'hashed',
        ];
    }

    
    // Opcional: Define explícitamente qué columnas usar para la autenticación
    
    /**
     * Get the name of the unique identifier for the user.
     *
     * @return string
     */
    public function getAuthIdentifierName()
    {
        return 'Correo_Electronico'; // Usa 'correo' en lugar de 'email'
    }

    /**
     * Get the password for the user.
     *
     * @return string
     */
    public function getAuthPasswordName()
    {
        return 'Contraseña'; 
    }

    protected $primaryKey = 'idUsuario';

       public function getJWTIdentifier()
    {
        return $this->getKey();
    }

        public function getJWTCustomClaims()
    {
        return []; // Return an empty array or custom claims as needed
    }

       public function vehiculo(): HasOne
    {
        return $this->hasOne(ModeloVehiculo::class, 'idVehiculo', 'idUsuario');
    }


    public function notificacionesUsuarios(): HasMany
    {
        return $this->hasMany(ModeloNotificacionesUsuario::class,'usuario_id', 'idUsuario');
    }
}
