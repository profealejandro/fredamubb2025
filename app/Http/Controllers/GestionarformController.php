<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Municipalidad;
use Illuminate\Support\Facades\Auth;

use App\Models\Formulario;
use App\Models\Criterio;   // ✅ NUEVO

class GestionarformController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('solomuni', ['only' => ['index']]);
    }

    public function index()
    {
        $muni = Auth::user()->muni;

        // ✅ Antes: formularios.preguntas
        // ✅ Ahora: formularios.criterios (y si quieres, preguntas dentro del criterio)
        $municipalidades = Municipalidad::with([
                'formularios.criterios.principales.subpreguntas'
            ])
            ->where('nombre', $muni)
            ->get();

        return view('gestionarform', compact('municipalidades'));
    }

    public function create()
    {
        // ✅ Antes: Pregunta::all()
        // ✅ Ahora: Criterio::all()
        $criterios = Criterio::orderBy('id')->get();

        return view('crearform', compact('criterios'));
    }

    public function guardarFormulario(Request $request)
    {
        $request->validate([
            'municipalidad_id' => ['required', 'integer'],
            'criterios' => ['required', 'array'],
            'criterios.*' => ['integer', 'exists:criterios,id'],
        ]);

        $municipalidad_id = $request->input('municipalidad_id');

        // Crear formulario
        $formulario = Formulario::create([
            'municipalidad_id' => $municipalidad_id
        ]);

        // ✅ Antes: foreach creando FormularioPregunta
        // ✅ Ahora: attach al pivot formulario_criterio
        $formulario->criterios()->attach($request->input('criterios'));

        return response()->json(['message' => 'Formulario guardado con éxito']);
    }
}
