<?php

namespace App\Http\Controllers\Api;

use Illuminate\Support\Facades\Config; 
use Illuminate\Contracts\Auth\Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Usuario;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;

class UsuarioApi extends Controller
{
    public function prueba(){

        $usuarios = Usuario::all();

        if($usuarios->isEmpty()){
            $data = [
                'message' => 'No se encontraron usuarios',
                'status' => 404,
            ];
            return response()->json($data, 404);
        }

        return response()->json($usuarios, 200); 
    }

    public function registrarUsuario(Request $request)
    {
       $validador = Validator::make($request->all(),[
            'Vehiculo' => 'required',
            'Nombre' => 'required',
            'Correo_Electronico' => [
                'required',
                'email', 
                function ($attribute, $value, $fail) {
                $user = Usuario::where('Correo_Electronico', $value)->first();

                if ($user) {
                    if ($user->estatus === 'Activo') {
                        // Caso 1: Existe y está activo
                        $fail('El usuario ya está registrado.');
                    } elseif ($user->estatus === 'inactivo') {
                        // Caso 2: Existe pero está inactivo
                        $fail('El usuario ya existe ¿quiere reactivarlo?');
                    }
           
                }
               
            },
        ],

            'Contraseña' => 'required',
            'Rol' => 'required',
            'ViajeroRecurrente' => 'required' 
       ]);

        if($validador->fails()){
            $data = [
                'mensaje' => 'Error en los datos ingresados',
                'errores' => $validador->errors(),
                'status' => 400,
            ];
            return response()->json($data, 400);
        }

        $usuario =Usuario::create(
            [   'Vehiculo' => $request->Vehiculo,
                'Nombre' => $request->Nombre,
                'Correo_Electronico'=> $request->Correo_Electronico,
                'Contraseña'=> $request->Contraseña,
                'Rol'=> $request->Rol,
                'VencimientoLicencia'=> $request->VencimientoLicencia,
                'LicenciaConducir'=> $request->LicenciaConducir,
                'estatus'=> 'Activo',
                'ViajeroRecurrente'=> $request->ViajeroRecurrente,]
            ); 
        
        if(!$usuario){
            $data = [
                'mensaje' =>'Error al crear el usuario',
                'status' => 500];
            return response()->json($data, 500);
        }

        $data = [
            'mensaje' => 'Usuario registrado exitosamente',
            'status' => 201,
        ];
        return response()->json($data, 201);
    }


    public function login(Request $request)
    {
        // 1. Validar que los campos email y password estén presentes y sean válidos
        $request->validate([
            'Correo_Electronico' => ['required', 'email'],
            'Contraseña' => ['required'],
        ]);

        
        $credentials=[
            'Correo_Electronico' => $request->input('Correo_Electronico'),
            'password' => $request->input('Contraseña'),
        ];
        $token = null;

        try {
            // Intenta autenticar al usuario y generar el token

            if (!$token = JWTAuth::attempt($credentials)) {
                
                return response()->json(['error' => 'invalid_credentials'], 401);
            }
        } catch (JWTException $e) {
            // Maneja errores si no se puede crear el token
            return response()->json(['error' => 'could_not_create_token'], 500);
        }
      
        // Si es exitoso, devuelve el token como respuesta JSON
        return response()->json(compact('token'));   
    }

    

    public function getUsuario(Request $request)
    {
        $id =$request->id;

        $usuario = Usuario::where('idUsuario', $id)->first();

        if($usuario){
            if($usuario->LicenciaConducir){
                $usuario->LicenciaConducir = base64_encode($usuario->LicenciaConducir);
            }

            return response()->json($usuario, 200);
        }else{
                 $data = [
                'mensaje' =>'Usuario no encontrado',
                'status' => 401];
            return response()->json($data, 404);
        }


    }

    public function updateUsuario(Request $request){
       $validacion = Validator::make($request->all(),[
                'Nombre' => 'required',
                'Correo_Electronico' => [
                    'required',
                    'email', 
                ],

                'Contraseña' => 'required',
                'Rol' => 'required',
                'ViajeroRecurrente' => 'required' 
        ]);
        
        if ($validacion->fails()){
          
            return response()->json([
                "mensaje" => "Datos incompletos o erroneos",
                "status" => 500
            ]);
        }

        $usuario = Usuario::where('idUsuario', $request->id)->first();

        if($usuario){
            
          
                $usuario->Vehiculo = $request->Vehiculo;
                $usuario->Nombre = $request->Nombre;
                $usuario->Correo_Electronico = $request->Correo_Electronico;
                $usuario->Contraseña = $request->Contraseña;
                $usuario->Rol = $request->Rol;
                $usuario->ViajeroRecurrente = $request->ViajeroRecurrente;
                $usuario->save(); 


                return response()->json( [
                    "mensaje" =>"Usuario Actualizado",
                    "status" => 200
                ]);
            }else{

                return response()->json([ "message"=> 'usuario no encontrado', 404]);
            }
    }

    public function passwordValidation(Request $request)
    {
        $validacion = Validator::make($request->all(),[
        'idUsuario' => 'required',
        'Contraseña' => 'required'
        ]);

        if($validacion->fails()){
            return response()->json(["message"=>"ingresa la contraseña"]);
        }

        $usuario = Usuario::where('idUsuario', $request->idUsuario)->first();
        if($usuario){
            $contraseña_actual = $usuario->Contraseña;
            $contraseña_a_comparar = $request->Contraseña;
         
            if(Hash::check($contraseña_a_comparar, $contraseña_actual)){
                return response()->json(["valid"=> true]);
            }else{
                return response()->json(["valid"=> false]);
            }
        }else{
            return response()->json(["message"=> "Usuario no encontrado"]);
        }


    }

    public function reactivarUsuario(Request $request)
    {
        // $validacion = Validator::make($request->all(),[
        // 'idUsuario' => 'required',
        // ]);

        // if($validacion->fails()){
        //     return response()->json(["message"=>"ingresa un usuario valido"]);
        // }

        $usuario = Usuario::where("idUsuario", $request->idUsuario)->first();
        if ($usuario){
            $usuario->estatus = "Activo";
            $usuario->save(); 

            return response()->json(["message" => "Usuario reactivado"]);
        }else{
            return response()->json(["message"=> "Usuario no encontrado"]);
        }

    }

        public function eliminarUsuario(Request $request)
    {
        $usuario = Usuario::where("idUsuario", $request->id)->first();
        if ($usuario){
            $usuario->estatus = "inactivo";
            $usuario->save(); 

            return response()->json(["message" => "Usuario eliminado"]);
        }else{
            return response()->json(["message"=> "Usuario no encontrado"]);
        }
    }

    protected function respondWithToken($token)
    {
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => JWTAuth::factory()->getTTL() * 3600 // Tiempo de expiración en segundos
        ]);

    }
}