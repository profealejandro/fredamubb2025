<?php

namespace App\Http\Controllers;

use App\Models\Municipalidad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\Resultado;


class EvamuniController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('solotra', ['only' => ['index']]);
    }
    public function index()
    {
        //$municipalidades = Municipalidad::with('formularios.preguntas')->get();
        //return view('evamuni', compact('municipalidades'));

        // Obtiene el nombre de la municipalidad del usuario autenticado
        /*
         $muni = Auth::user()->muni;

         // Consulta para obtener las municipalidades y sus formularios cuyo nombre coincide con $muni
         $municipalidades = Municipalidad::with('formularios.preguntas')
             ->where('nombre', $muni)
             ->get();
 
         return view('evamuni', compact('municipalidades'));
        */
        // Obtiene el nombre de la municipalidad del usuario autenticado
        $muni = Auth::user()->muni;

        // Consulta para obtener las municipalidades y sus formularios cuyo nombre coincide con $muni
        $municipalidades = Municipalidad::with(['formularios' => function ($query) {
            $query->orderBy('id', 'desc')
                ->take(1)
                ->with('criterios.principales.subpreguntas');
        }])
            ->where('nombre', $muni)
            ->get();


        return view('evamuni', compact('municipalidades'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function guardar(Request $request)
    {
        $formularioId = $request->input('formularioId');
        $puntaje = $request->input('puntaje');
        $codigoDocumento = $request->input('codigoDocumento');
        $min = $request->input('min');
        $max = $request->input('max');

        // Crea una nueva instancia de Resultado y guarda los datos
        $resultado = new Resultado;
        $resultado->formulario_id = $request->formularioId;
        $resultado->cod_documento = $request->codigoDocumento;
        $resultado->puntaje = $request->puntaje;
        $resultado->min = $request->min;
        $resultado->max = $request->max;

        // 👇 USUARIO AUTENTICADO
        $resultado->user_id = Auth::id();
        $resultado->user_email = Auth::user()->email;


        // Guarda el resultado en la base de datos
        $resultado->save();

        return response()->json(['message' => 'Resultado guardado con éxito']);
    }

    public function store(Request $request) {}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
