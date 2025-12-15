@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-sm-10">
                <div class="alert alert-primary" role="alert">
                    <div class="container-fluid" style="text-align: center">
                        <a class="navbar-brand" href="#">
                            <img src="img/icono_municipalidad.png" alt="Logo" width="60" height="50"
                                class="d-inline-block align-text-top">
                            <h4 style="text-align: center">Ilustre Municipalidad de {{ Auth::user()->muni }}</h4>
                        </a>
                    </div>
                </div>
            </div>
        </div>




        <div class="row justify-content-center">
            <div class="col-sm-5">
                <div class="card mb-4" style="max-width: 540px;">
                    <div class="row g-0">
                        <div class="col-md-8">
                            <div class="card-body">
                                <h5 class="card-title">Ver Formularios</h5>
                                <p class="card-text" style="text-align: justify;">
                                    Revisar los formularios realizados a través del tiempo junto con los criterios DQ
                                    seleccionados.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <img src="img/ver_formulario.png" class="img-fluid rounded-start">
                        </div>
                        <div class="d-flex justify-content-center mb-2"><a href="{{ url('/gestionarformulario') }}"
                                class="btn btn-primary">Ver</a></div>
                    </div>
                </div>
            </div>

            <div class="col-sm-5">
                <div class="card mb-4" style="max-width: 540px;">
                    <div class="row g-0">
                        <div class="col-md-8">
                            <div class="card-body">
                                <h5 class="card-title">Crear Formulario</h5>
                                <p class="card-text" style="text-align: justify;">Construir un formulario en base a variados
                                    criterios DQ para evaluar los datos abiertos del municipio.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <img src="img/crear_formulario.png" class="img-fluid rounded-start p-2">
                        </div>
                        <div class="d-flex justify-content-center mb-2"><a href="{{ route('gestionarformulario.create') }}"
                                class="btn btn-primary">Crear</a></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-sm-10">
                <nav class="navbar" style="background-color: #e3f2fd; border-radius: 10px;">
                    <div class="container d-flex justify-content-center">
                        <img src="img/logo_ubb.png" width="3%" height="3%" class="m-2">
                        <h6 class="text-center logo-text mt-2" style="position: relative;">Universidad del Bío-Bío</h6>
                    </div>
                    
                </nav>
            </div>
        </div>
        
        
        
    </div>
@endsection
