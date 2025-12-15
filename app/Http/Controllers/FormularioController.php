<?php

namespace App\Http\Controllers;

use App\Models\Resultado;
use Illuminate\Http\Request;

class FormularioController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('solotra', ['only' => ['index']]);
    }

    public function index()
    {
        return view('evaresul');
    }

    public function buscarPuntajePorCodigo(Request $request)
    {
        $codigo = trim((string) $request->input('codigo'));

        // Validación básica
        if ($codigo === '') {
            return response()->json([
                'found' => false,
                'message' => 'Debe ingresar el Código del Documento',
            ], 422);
        }

        $resultado = Resultado::where('cod_documento', $codigo)->latest()->first();

        if (!$resultado) {
            return response()->json([
                'found' => false,
                'message' => 'Documento no encontrado',
            ], 200);
        }

        // Fecha y hora desde created_at (timestamp de cuando se guardó el resultado)
        $fecha = optional($resultado->created_at)->format('d-m-Y');
        $hora  = optional($resultado->created_at)->format('H:i:s');

        // (Opcional) si sigues usando una vista parcial:
        $html = view('resultadoparcial', ['resultado' => $resultado])->render();

        return response()->json([
            'found' => true,
            'codigo' => $resultado->cod_documento,
            'puntaje' => $resultado->puntaje,
            'min' => $resultado->min,
            'max' => $resultado->max,
            'fecha' => $fecha,
            'hora' => $hora,
            'created_at' => optional($resultado->created_at)->toISOString(),
            
        ], 200);
    }
}
