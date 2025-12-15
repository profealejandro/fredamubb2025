@extends('layouts.app')

@section('content')
<div class="container">

    {{-- HEADER --}}
    <div class="row justify-content-center">
        <div class="col-sm-10">
            <div class="alert alert-primary text-center">
                <img src="{{ asset('img/icono_municipalidad.png') }}" width="60" height="50">
                <h4>Ilustre Municipalidad de {{ Auth::user()->muni }}</h4>
            </div>
        </div>
    </div>

    {{-- CONTENIDO --}}
    <div class="row justify-content-center">
        <div class="col-sm-10">

            <nav style="background-color:#e3f2fd; border-radius:10px; padding:10px; margin-bottom:20px;">
                @foreach ($municipalidades as $municipalidad)

                    <h2>Municipalidad: {{ $municipalidad->nombre }}</h2>

                    @foreach ($municipalidad->formularios as $formulario)

                        <nav style="background-color:#82c9fc; border-radius:10px; padding:10px; margin-bottom:20px;">
                            <h3>Formulario ID: {{ $formulario->id }}</h3>

                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th style="width: 20%;">Criterio</th>
                                        <th style="width: 80%;">Pregunta</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    {{-- CRITERIOS --}}
                                    @foreach ($formulario->criterios as $criterio)

                                        {{-- PREGUNTA PRINCIPAL --}}
                                        @foreach ($criterio->principales as $principal)
                                            <tr class="table-primary">
                                                <td>
                                                    <b>{{ $criterio->nombre }}</b>
                                                </td>
                                                <td>
                                                    <b>{{ $principal->enunciado }}</b>
                                                </td>
                                            </tr>

                                            {{-- SUBPREGUNTAS --}}
                                            @foreach ($principal->subpreguntas as $sub)
                                                <tr>
                                                    <td></td>
                                                    <td>
                                                        — {{ $sub->enunciado }}
                                                    </td>
                                                </tr>
                                            @endforeach

                                        @endforeach

                                    @endforeach

                                </tbody>
                            </table>
                        </nav>

                    @endforeach

                @endforeach
            </nav>

        </div>
    </div>

    {{-- FOOTER --}}
    <div class="row justify-content-center">
        <div class="col-sm-10">
            <nav class="navbar" style="background-color:#e3f2fd; border-radius:10px;">
                <div class="container d-flex justify-content-center">
                    <img src="{{ asset('img/logo_ubb.png') }}" width="40" class="m-2">
                    <h6 class="mt-2">Universidad del Bío-Bío</h6>
                </div>
            </nav>
        </div>
    </div>

</div>
@endsection
