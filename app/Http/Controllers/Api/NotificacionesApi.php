<?php

namespace App\Http\Controllers\Api;


use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\ModeloNotificacion;
use App\Models\Usuario;
use App\Models\ModeloNotificacionesUsuario;
use Exception;
use Illuminate\Http\Client\ResponseSequence;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;
use PhpParser\Node\Stmt\TryCatch;
use Throwable;

use function PHPUnit\Framework\isEmpty;

class NotificacionesApi extends Controller
{
    public function crearNotificacion(Request $request)
    {
        $validacion = Validator::make($request->all(),[
           
            'origen' => 'required',
            'titulo' => 'required|string',
            'mensaje' => 'required|string',
            'referencia_id' => 'required'
        ]);
        // dd($request->idUsuario);
        $tipo = 'sistema';

        if($validacion->fails()){
            return response()->json(['error' => 'Datos incorrectos', 400]);
        }

        try{
            $notificacion = new ModeloNotificacion;
            $notificacion->tipo = $tipo;
            $notificacion->origen = $request->origen;
            $notificacion->titulo = $request->titulo;
            $notificacion->mensaje = $request->mensaje;
            $notificacion->referencia_id = $request->referencia_id;
            
            $notificacion->save();
          
            $notificaciones_usuario = new ModeloNotificacionesUsuario;
            $notificaciones_usuario->notificacion_id = $notificacion->idNotificaciones;
            $notificaciones_usuario->usuario_id = $request->idUsuario;
            $notificaciones_usuario->save();
            return response()->json(['message'=> "Notificación creada", 'id' =>$notificacion->idNotificaciones]);

        }catch(Exception $e){
            return response()->json(['message'=> 'Error al guardar la notificacion', $e]);
        }
    }


    public function notificacionPorRol(Request $request)
    {
        $validacion = Validator::make($request->all(),[
            'rol'=> 'required|string',
            'origen' => 'required',
            'titulo' => 'required|string',
            'mensaje' => 'required|string',
            'referencia_id' => 'required'
        ]);

        if($validacion->fails()){
            return response()->json(['error' => 'Datos incorrectos', 400]);
        }
        $tipo = 'sistema';


        try{
            $notificacion = new ModeloNotificacion;
            $notificacion->tipo = $request->tipo;
            $notificacion->origen = $request->origen;
            $notificacion->titulo = $request->titulo;
            $notificacion->mensaje = $request->mensaje;
            $notificacion->referencia_id = $request->referencia_id;
            
            $notificacion->save();
            $usuarios = Usuario::where('Rol', $request->rol)->get();
            foreach($usuarios as $usuario){
                $notificaciones_usuario = new ModeloNotificacionesUsuario;
                $notificaciones_usuario->notificacion_id = $notificacion->idNotificaciones;
                $notificaciones_usuario->usuario_id = $usuario->idUsuario;
                $notificaciones_usuario->save();
            }
            return response()->json(['message'=> "Notificaciones creadas", 200]);

        }catch(Exception $e){
            return response()->json(['error' => "error al guardar notificaciones",500]);
        }
    }

    public function getNotificaciones(Request $request)
    {
        try{
            $usuario = Usuario::find($request->idUsuario);
            if($usuario){
                $notificaciones_id = $usuario->notificacionesUsuarios()->pluck('notificacion_id');
                $notificaciones_usuario = ModeloNotificacion::whereIn('idNotificaciones', $notificaciones_id )->get();
            }
            return response()->json([$notificaciones_usuario, 200]);
        }catch(Exception $e){
            return response()->json(['error'=> 'error al intentar conseguir las notificaciones del usuario'], 500);
        }
    }

    public function marcarNotificacionLeida(Request $request)
    {
        $validacion = Validator::make($request->all(),[
            "idUsuario" => "required",
             "notificacionId" => "required"
        ]);

        if($validacion->fails()){
            return response()->json(["error" => "Faltan datos"]);
        }

        try{
            $usuario = Usuario::find($request->idUsuario);
            if($usuario){
                $notificacion = $usuario->notificacionesUsuarios()->where('notificacion_id', $request->notificacionId)->first();
                if($notificacion){
                $notificacion->leida = 1;
                $notificacion->save();
                return response()->json([$notificacion], 200);
            }else{
                return response()->json(["error" => "Notificacion no encontrada"]);
            }
            }
        }catch(Exception $e){
            return response()->json(["error" => "hubo un error al marcar la notificacion como leida"], 500);
        }
    }

    public function marcarNotificacionPorRolLeida(Request $request)
    {
        $validacion = Validator::make($request->all(),[
            "rol" => "required" ,
            "notificacionId" => "required"
        ]);

        if($validacion->fails()){
            return response()->json(["error" => 'Faltan campos por enviar']);
        }
        try {
            $usuarios = Usuario::where('Rol', $request->rol);
            $usuarios_ids = $usuarios->pluck('idUsuario');
            if($usuarios_ids->isNotEmpty()){
                $notificaciones_usuario = ModeloNotificacionesUsuario::whereIn('usuario_id', $usuarios_ids )->get();
                foreach($notificaciones_usuario as $notificacion){
                    $notificacion->leida = 1;
                    $notificacion->save();
                }
            return response()->json(['Se a actualizado la notificacion en todo el rol'], 200);
            }else{
                return response()->json(["error" => "Usuario no encantrado"]);
        } 
        } catch (\Throwable $th) {
            return response()->json(["error" => "Hubo un error al marcar la notificacion como leida"], 500);
        }
    }

    public function marcarTodasLasNotificacionesDelUsuario(Request $request)
    {
        $validacion = Validator::make($request->all(),[
            "idUsuario" => "required",
        ]);

        if($validacion->fails()){
            return response()->json(["error" => "No se envío el Id"]);
        }

        $usuario = Usuario::find($request->idUsuario);
        // dd($usuario->idUsuario);
        if($usuario){
            // $notificaciones_usuario = ModeloNotificacionesUsuario::whereIn('usuario_id', $usuario->idUsuario )->get();
            $notificaciones_usuario = $usuario->notificacionesUsuarios();
        
            foreach($notificaciones_usuario as $notificacion){
                $notificacion->leida = 100;
                $notificacion->save();
            }
        return response()->json(['Se a actualizado todas las notificaciones del usuario'], 200);
        }else{
            return response()->json(["error" => "Usuario no encantrado"]);
        }
   
    }
}
