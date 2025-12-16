<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Models\ModeloBitacoras;
use Exception;
use Carbon\Carbon;

class BitacorasApi extends Controller
{
    public function consultarBitacoras()
    {
        $bitacoras = ModeloBitacoras::whereNotNull("horaEntrada")->get();
        // $bitacoras = ModeloBitacoras::all();

        if ($bitacoras){
            return response()->json($bitacoras);
        } else {
            return responsa()->json([ "error" => "error al obtener usuario" ]);
        }
    }

    public function consultarBitacoraEspecifica(Request $request)
    {
        $idBitacora =$request->id;

        $bitacora = ModeloBitacoras::where("idBitacora", $idBitacora)->first();

        if ($bitacora){
            return response()->json($bitacora);
        } else {
            return response()->json(["error" => "error al obtener bitacora"]);
        }
    }

    public function registrarBitacora(Request $request)
    {
        $validador = Validator::make($request->all(), [
            "viaje" => "required",
            "conductor" => "required",
            "vehiculo" => "required",
            "fecha" => "required",
            "horaSalida" => "required",
            "actividad" => "required",
            "destino" => "required",
            "kilometrajeInicial" => "required",
            "kilometrajeError" => "required",
            "gasSalida" => "required",
            "gasError" => "required"
        ]);

        if($validador->fails()){
            return response()->json(['mensaje' => 'Error en los datos ingresados'], 400);
        }

        $bitacora = new ModeloBitacoras();
        $bitacora->viaje = $request->viaje;
        $bitacora->conductor = $request->conductor;
        $bitacora->vehiculo = $request->vehiculo;
        $bitacora->fecha = $request->fecha;
        $bitacora->horaSalida = $request->horaSalida;
        $bitacora->actividad = $request->actividad;
        $bitacora->destino = $request->destino;
        $bitacora->kilometrajeInicial = $request->kilometrajeInicial;
        $bitacora->kilometrajeError = $request->kilometrajeError;
        $bitacora->gasSalida = $request->gasSalida;
        $bitacora->gasError = $request->gasError;
        $bitacora->save();

        if (!$bitacora){
            return response()->json([ "error" => "error al crear bitacora" ]);
        } else {        
            return response()->json([
                'idBitacora' => $bitacora->idBitacora,
                'viaje' => $bitacora->viaje,
                'conductor' => $bitacora->conductor,
                'vehiculo' => $bitacora->vehiculo,
                'fecha' => $bitacora->fecha,
                'horaSalida' => $bitacora->horaSalida,
                'actividad' => $bitacora->actividad,
                'destino' => $bitacora->destino,
                'kilometrajeInicial' => $bitacora->kilometrajeInicial,
                'kilometrajeError' => $bitacora->kilometrajeError,
                'gasSalida' => $bitacora->gasSalida,
                'gasError' => $bitacora->gasError,
            ], 201);
        }
    }

    public function editarBitacora (Request $request)
    {

         $validador = Validator::make($request->all(), [
            "viaje" => "required",
            "data" => "required"
         ]);

         if($validador->fails()){
            return response()->json(['mensaje' => 'Error en los datos ingresados', 400]);
        }

        $viaje  = $request->input('viaje');
        $campos = $request->input('data', []);

        if (empty($campos)) {
            return response()->json([
                'error' => 'no hay datos para actualizar'
            ], 400);
        }
        $bitacora = ModeloBitacoras::where("viaje", $viaje)->first();

        if (!$bitacora) {
            return response()->json([
                "message" => "bitacora no encontrada"
            ]);
        }

        $camposValidos = [
            'kilometrajeFinal',
            'gasFinal',
            'horaEntrada',
            'tipoGasolina',
            'montoSolicitado',
            'litrosLLenados',
            'montoPagEfectivo',
            'montoPagOtro',
            'Observaciones',
        ];

        $datosActualizar = array_intersect_key(
            $campos,
            array_flip($camposValidos)
        );


        if (!empty($datosActualizar['horaEntrada']) && !empty($bitacora->horaSalida)) {
           $entrada = Carbon::createFromTimeString($datosActualizar['horaEntrada']);
            $salida  = Carbon::createFromTimeString($bitacora->horaSalida);

            $datosActualizar['duracion_Recorrido'] = $salida->diffInMinutes($entrada);
        }

        // Update
        $bitacora->update($datosActualizar);

        return response()->json([
            'message' => 'Datos de la bitacora actualizados correctamente',
            'referencia_id' => [
                'idBitacora' => $bitacora->idBitacora
            ]
        ]);

    }

    public function revisarUltimoRegistroVehiculo(Request $request)
    {
        $vehiculo = $request->vehiculo;

        $bitacora = ModeloBitacoras::where("vehiculo", $vehiculo)->orderByDesc('idBitacora')->first();

        if(!$bitacora){
            return response()->json([
                "error" => "no hay bitacoras para este vehiculo"
            ], 404);
        }

        return response()->json($bitacora);
    }

    public function agregarProblemas(Request $request)
    {
        $validador = Validator::make($request->all(), [
            "viaje" => "required",
            "conductor" => "required",
            "vehiculo" => "required",
            "problema" => "required",
            "fotos" => "required",
            "videos" => "required"
        ]);

        if($validador->fails()){
            return response()->json(['mensaje' => 'Error en los datos ingresados', 400]);
        }

        $viaje = $request->viaje;
        $conductor = $request->conductor;
        $vehiculo = $request->vehiculo;
        $problema = $request->problema;

        $fotos  = $request->input("fotos", []);
        $videos = $request->input("videos", []);

        if (is_string($fotos)) {
            $fotos = [$fotos];
        }

        if (is_string($videos)) {
            $videos = [$videos];
        }

        $convertir = function ($arr, $tipo) {
            return collect($arr ?? [])
                ->filter(fn ($m) => is_array($m) && !empty($m['base64']))
                ->map(function ($m) use ($tipo) {
                    $base64 = preg_replace(
                        '/^data:(image|video)\/\w+;base64,/',
                        '',
                        $m['base64']
                    );

                    return [
                        'tipo'   => $tipo ?? ($m['type'] ?? 'desconocido'),
                        'base64' => $base64,
                    ];
                })
                ->values()
                ->toArray();
        };

        $dataFinal = array_merge(
            $convertir($fotos, 'image'),
            $convertir($videos, 'video')
        );

        // 5️⃣ Unir fotos y videos
        $dataFinal = array_merge(
            $convertir($fotos, 'image'),
            $convertir($videos, 'video')
        );

        // 6️⃣ Guardar como JSON
        $jsonMedios = json_encode($dataFinal);

        // 7️⃣ Insert con Eloquent
        $problemaGuardado = ModeloProblemas::create([
            'viaje'     => $viaje,
            'conductor' => $conductor,
            'vehiculo'  => $vehiculo,
            'problema'  => $problema,
            'medios'    => $jsonMedios,
        ]);

        // 8️⃣ Respuesta
        return response()->json([
            'idProblema'  => $problemaGuardado->id,
            'viaje'       => $viaje,
            'conductor'   => $conductor,
            'vehiculo'    => $vehiculo,
            'problema'    => $problema,
            'totalMedios' => count($dataFinal),
        ]);
    }

    public function consultarPorViaje(Request $request)
    {
        $viaje = $request->viaje;

        $bitacora = ModeloBitacoras::where("viaje", $viaje)->first();

        if(!$bitacora){
            return response()->json([
                "error" => "no hay bitacoras registrada con este viaje"
            ], 404);
        }

        return response()->json($bitacora);
    }
}
