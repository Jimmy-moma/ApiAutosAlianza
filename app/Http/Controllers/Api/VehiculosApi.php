<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ModeloVehiculo;
use Exception;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;

use function Laravel\Prompts\error;

class VehiculosApi extends Controller
{

    public function getVehiculos()
    {
        $vehiculos = ModeloVehiculo::where('Estatus', '!=', 'Eliminado')->get();

    // Mapeamos la colección para codificar la imagen en cada elemento
    $vehiculosConImagenBase64 = $vehiculos->map(function ($vehiculo) {
        // Clonamos el objeto para evitar mutaciones inesperadas si el modelo se usa más tarde
        $vehiculoArray = $vehiculo->toArray();

    // Manejamos el valor NULL de forma segura
        if ($vehiculo->Foto !== null) {
            $vehiculoArray['Foto'] = base64_encode($vehiculo->Foto);
        } else {
            $vehiculoArray['Foto'] = null; // Opcional, solo si quieres un campo nuevo
        }
        return $vehiculoArray;
    });

    // Devolvemos la nueva colección modificada como JSON
    return Response::json([
        'data' => $vehiculosConImagenBase64,
        'status' => 200
    ]);

    }

    public function registrarVehiculo(Request $request)
    {
        $validacion= Validator::make($request->all(),[ 
        "Vehiculo" => 'required|string',
        "Placas" => 'required|string',
        "Serie" => 'required|string',
        "No_Inventario" => 'required|string',
        "Foto" => 'required|string',
        "Estatus" => 'required|string',
        "gasLlegada" => 'required|int',
        "kilometrajeLlegada" => 'required|int',
        "responsable" => 'required|string']);

        if($validacion->fails()){
            return response()->json(["message", "Datos faltantes o incorrectos"]);
        }
        $patron = "/^data:image\/\w+;base64,/";

        if($request->Foto){
        //eliminar encabezado base 64
            $base64 = preg_replace($patron, "", $request->Foto);
            $foto = base64_decode($base64);
        
        }
        try{
            $nuevo_vehiculo = new ModeloVehiculo;
          
            $nuevo_vehiculo->Vehiculo = $request->Vehiculo;
            $nuevo_vehiculo->Placas = $request->Placas;
            $nuevo_vehiculo->Serie = $request->Serie;
            $nuevo_vehiculo->No_Inventario = $request->No_Inventario;
            $nuevo_vehiculo->Foto = $foto;
            $nuevo_vehiculo->Estatus = $request->Estatus;
            $nuevo_vehiculo->gasLlegada = $request->gasLlegada;   
            $nuevo_vehiculo->kilometrajeLlegada = $request->kilometrajeLlegada;
            $nuevo_vehiculo->responsable = $request->responsable;

            $nuevo_vehiculo->save();
            return response()->json(["id" => $nuevo_vehiculo->id, $request->all()]);
        }catch(Exception $e){
            return response()->json(["error"=> "Error al agregar vehiculo"]);
        }
    }

    public function eliminarVehiculo(Request $request)
    {
        $vehiculo = ModeloVehiculo::where('idVehiculo', $request->id)->first();
    
        if($vehiculo)
        {
            try{
     
                $vehiculo->Estatus = "Eliminado" ;
                $vehiculo->save();
                return response()->json(["message" => "Vehiculo eliminado correctamente"]);
            }catch(Exception $e){
                return response()->json(["message" => "Error al eliminar vehiculo", $e]);
            }
        }else{
            return response()->json(["message" => "Vehiculo no encontrado"]);
        }
    }
    
    public function getVehiculosLibres()
    {   
        try{
            $vehiculo = ModeloVehiculo::select("idVehiculo", "Vehiculo", "Placas")->where('Estatus', 'Libre')->get();

            
            return response()->json([$vehiculo, "status" => 200]);
        }catch(Exception $e){
            return response()->json(["error" => "error al obtener vehiculos","status"=>500]);
        }


    }

    public function getVehiculo(Request $request)
    {
        try{
            $vehiculo = ModeloVehiculo::where('idVehiculo', $request->id)->get();
             // Mapeamos la colección para codificar la imagen en cada elemento
            $vehiculosConImagenBase64 = $vehiculo->map(function ($vehiculo) {
                // Clonamos el objeto para evitar mutaciones inesperadas si el modelo se usa más tarde
                $vehiculoArray = $vehiculo->toArray();

            // Manejamos el valor NULL de forma segura
                if ($vehiculo->Foto !== null) {
                    $vehiculoArray['Foto'] = base64_encode($vehiculo->Foto);
                    } else {
                        $vehiculoArray['Foto'] = null; // Opcional, solo si quieres un campo nuevo
                    }
                    return $vehiculoArray;
                });
                return Response::json([
                    'data' => $vehiculosConImagenBase64,
                    'status' => 200
                ]);
        }catch(Exception $e){
            return response()->json(["error" => "error al obtener datos del vehiculo"]);
        }
    }


    public function actualizarVehiculo(Request $request)
    {
        $validacion= Validator::make($request->all(),[ 
        "Vehiculo" => 'required|string',
        "Placas" => 'required|string',
        "Serie" => 'required|string',
        "No_Inventario" => 'required|string',
        "Foto" => 'required|string',
        "responsable" => 'required|string']);
       

        if($validacion->fails()){
            return response()->json(["message", "Datos faltantes o incorrectos"]);
        }

        $patron = "/^data:image\/\w+;base64,/";

        if($request->Foto){
        //eliminar encabezado base 64
            $base64 = preg_replace($patron, "", $request->Foto);
            $foto = base64_decode($base64);
        
        }
        try{

            $vehiculo =  ModeloVehiculo::where('idVehiculo', $request->id)->first();
            $vehiculo->Vehiculo = $request->Vehiculo;
            $vehiculo->Placas = $request->Placas;
            $vehiculo->Serie = $request->Serie;
            $vehiculo->No_Inventario = $request->No_Inventario;
            $vehiculo->Foto = $foto;
            $vehiculo->responsable = $request->responsable;
            $vehiculo->save();
            return response()->json(["message" => "Vechiculo actualizado correctamente"]);
        }catch(Exception $e){
            return response()->json(["error"=> "Error al editar vehiculo", $e]);
        }
    }


    public function editarEstatus(Request $request)
    {
        $validacion= Validator::make($request->all(),[ 
            "Estatus" => 'required|string',
        ]);

        if($validacion->fails()){
            return response()->json(["message", "Datos faltantes o incorrectos"]);
        }

        try{

            $vehiculo =  ModeloVehiculo::where('idVehiculo', $request->id)->first();
            $vehiculo->Estatus = $request->Estatus;
        
            $vehiculo->save();
            return response()->json(["message" => "Estatus actualizado correctamente"]);
        }catch(Exception $e){
            return response()->json(["error"=> "Error al actualizar estado vehiculo", $e]);
        }
    }

    public function actualizarKilometraje(Request $request)
    {
        $validacion= Validator::make($request->all(),[ 
            "kilometraje" => 'required|int',
        ]);

        if($validacion->fails()){
            return response()->json(["message" => "error al ingresar los datos"]);
        }

        try{

            $vehiculo =  ModeloVehiculo::where('idVehiculo', $request->id)->first();
            $kmAnterior = $vehiculo->kilometrajeMantenimiento; 

            $vehiculo->kilometrajeMantenimiento = $kmAnterior + $request->kilometraje;
        
            $vehiculo->save();
            return response()->json(["message" => "Kilometraje actualizado correctamente"]);
        }catch(Exception $e){
            return response()->json(["error"=> "Error al actualizar Kilometraje vehiculo", $e]);
        }
    }


    public function resetearKilometraje(Request $request)
    {
        try{

            $vehiculo =  ModeloVehiculo::where('idVehiculo', $request->id)->first();
           

            $vehiculo->kilometrajeMantenimiento = 0;
        
            $vehiculo->save();
            return response()->json(["message" => "Kilometraje reseteado correctamente"]);
        }catch(Exception $e){
            return response()->json(["error"=> "Error al resetear Kilometraje vehiculo", $e]);
        }
    }
}
