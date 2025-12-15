@extends('layouts.app')

@section('content')
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Crear Formulario</title>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        .custom-tooltip {
            --bs-tooltip-bg: #38acff;
            --bs-tooltip-color: #ffffff;
        }
    </style>
</head>

<body>
<div class="container">

    {{-- Header --}}
    <div class="row justify-content-center">
        <div class="col-sm-10">
            <div class="alert alert-primary text-center">
                <img src="{{ asset('img/icono_municipalidad.png') }}" width="60" height="50">
                <h4>Ilustre Municipalidad de {{ Auth::user()->muni }}</h4>
            </div>
        </div>
    </div>

    {{-- Formulario --}}
    <div class="row justify-content-center">
        <div class="col-sm-10">
            <nav style="background-color:#e3f2fd; border-radius:10px; padding:10px;">
                <h2 class="text-center">Crear Nuevo Formulario</h2>
                <h4>Seleccione los criterios a evaluar</h4>

                <form>
                    @csrf
                    <input type="hidden" name="municipalidad_id" value="{{ Auth::user()->id_muni }}">

                    <div class="row">

                        {{-- CRITERIOS BASE --}}
                        <div class="col-4">
                            <nav style="background-color:#82c9fc; border-radius:10px; padding:10px;">
                                <h5>
                                    Criterios DQ Base
                                    <i class="bi bi-patch-question"
                                       data-bs-toggle="tooltip"
                                       title="Criterios mínimos obligatorios"></i>
                                </h5>

                                @foreach ($criterios->take(5) as $criterio)
                                    <div class="form-check">
                                        <input class="form-check-input"
                                               type="checkbox"
                                               name="criterios[]"
                                               value="{{ $criterio->id }}"
                                               checked
                                               disabled>

                                        <label class="form-check-label">
                                            {{ $criterio->nombre }}
                                        </label>

                                        <i class="bi bi-patch-question"
                                           data-bs-toggle="tooltip"
                                           title="Importancia: {{ $criterio->importancia }} | Ponderación: {{ $criterio->ponderacion }}">
                                        </i>
                                    </div>
                                @endforeach
                            </nav>
                        </div>

                        {{-- CRITERIOS ADICIONALES --}}
                        <div class="col-8">
                            <nav style="background-color:#69baf4; border-radius:10px; padding:10px;">
                                <h5>
                                    Criterios DQ Adicionales
                                    <i class="bi bi-patch-question"
                                       data-bs-toggle="tooltip"
                                       title="Criterios opcionales"></i>
                                </h5>

                                <div class="row">
                                    @foreach ($criterios->skip(5) as $criterio)
                                        <div class="col-6">
                                            <div class="form-check">
                                                <input class="form-check-input"
                                                       type="checkbox"
                                                       name="criterios[]"
                                                       value="{{ $criterio->id }}">

                                                <label class="form-check-label">
                                                    {{ $criterio->nombre }}
                                                </label>

                                                <i class="bi bi-patch-question"
                                                   data-bs-toggle="tooltip"
                                                   title="Importancia: {{ $criterio->importancia }} | Ponderación: {{ $criterio->ponderacion }}">
                                                </i>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </nav>
                        </div>

                    </div>

                    <div class="text-center mt-3">
                        <button type="button" class="btn btn-primary" id="guardar-btn">
                            Crear Formulario
                        </button>
                    </div>
                </form>
            </nav>
        </div>
    </div>

    {{-- Footer --}}
    <div class="row justify-content-center mt-2">
        <div class="col-sm-10">
            <nav class="navbar" style="background-color:#e3f2fd; border-radius:10px;">
                <div class="container justify-content-center">
                    <img src="{{ asset('img/logo_ubb.png') }}" width="40">
                    <h6 class="ms-2">Universidad del Bío-Bío</h6>
                </div>
            </nav>
        </div>
    </div>

</div>

<script>
$(document).ready(function () {
    $('[data-bs-toggle="tooltip"]').tooltip();

    $('#guardar-btn').click(function () {

        const csrfToken = $('meta[name="csrf-token"]').attr('content');
        const municipalidadID = $('input[name="municipalidad_id"]').val();
        const criterios = [];

        $('input[name="criterios[]"]:checked').each(function () {
            criterios.push($(this).val());
        });

        $.ajax({
            method: 'POST',
            url: '/crear-formulario',
            data: {
                _token: csrfToken,
                municipalidad_id: municipalidadID,
                criterios: criterios
            },
            success: function () {
                alert('Formulario creado con éxito');
                window.location.href = '/municipalidad';
            },
            error: function (error) {
                console.error(error);
                alert('Error al crear formulario');
            }
        });
    });
});
</script>

</body>
</html>
@endsection
