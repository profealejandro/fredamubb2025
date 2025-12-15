@extends('layouts.app')

@section('content')
    <!DOCTYPE html>
    <html lang="es">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Buscar Resultado</title>

        <!-- jQuery + Bootstrap Icons -->
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
        <link href="css/heroes.css" rel="stylesheet">

        <style>
            .estrella {
                font-size: 2rem;
                color: #ddd;
            }

            .estrella.activa {
                color: #f1c40f;
            }
        </style>

        {{-- PASAMOS EL CORREO A JS --}}
        <script>
            const usuarioEmail = "{{ Auth::user()->email }}";
        </script>
    </head>

    <body>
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
                <div class="col-sm-10">
                    <nav class="navbar" style="background-color: #e3f2fd; border-radius: 10px;">
                        <div class="container">
                            <div class="row align-items-center g-lg-5 py-5">

                                <div class="col-lg-7 text-center text-lg-start">
                                    <h2 style="text-align: center">Ingresa el código del documento a buscar.</h2>
                                    <div style="text-align: center">
                                        <img src="img/buscar.png" alt="Logo" width="180" height="170"
                                            class="d-inline-block align-text-top">
                                    </div>
                                </div>

                                <div class="col-md-10 mx-auto col-lg-5">
                                    <form class="p-4 p-md-5 border rounded-3 bg-body-tertiary" onsubmit="return false;">
                                        <div class="d-flex justify-content-center">
                                            <p class="text-body-secondary">Ejemplo: 1X23ATS1</p>
                                        </div>
                                        <input type="text" id="codigo-documento" class="form-control mb-3">
                                        <button type="button" class="w-100 btn btn-lg btn-primary" id="buscar-btn">
                                            Buscar
                                        </button>
                                    </form>
                                </div>

                            </div>
                        </div>
                    </nav>
                </div>
            </div>

            <div class="row justify-content-center mt-2">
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

        <!-- Modal para mostrar el resultado de la búsqueda -->
        <div class="modal fade" id="resultado-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Resultado de la Búsqueda</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                        <div class="d-flex">
                            <div class="col-6 d-flex flex-column justify-content-center align-items-center">
                                <img src="img/dq.gif" alt="GIF" style="width: 150px; height: 150px;">
                            </div>

                            <div class="col-6 d-flex flex-column justify-content-center align-items-center">

                                {{-- INFO GENERAL (solo si encuentra) --}}
                                <div id="info-busqueda" style="display:none;">
                                    <h6 id="codigo-ingresado"></h6>
                                    <p id="info-usuario" class="mb-1"></p>
                                    <p id="info-fecha" class="mb-1"></p>
                                    <p id="info-hora" class="mb-2"></p>
                                </div>

                                {{-- PUNTAJE --}}
                                <h5 id="resultado-puntaje" class="mt-2"></h5>

                                {{-- ESTRELLAS --}}
                                <div id="rating-estrellas" class="mt-2 text-center"></div>

                                

                                {{-- MENSAJES (ej: Documento no encontrado) --}}
                                <div id="resultado-content" class="w-100 text-center mt-2"></div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer d-flex justify-content-center">
                        <button type="button" class="btn btn-primary" id="aceptar-btn">Aceptar</button>
                    </div>

                </div>
            </div>
        </div>

        <script>
            $(document).ready(function() {

                $('#buscar-btn').click(function() {
                    const codigo = capturarDato().trim();

                    if (codigo === '') {
                        alert('Debe ingresar el Código del Documento antes de buscar.');
                        $('#codigo-documento').focus();
                        return;
                    }

                    mostrarResultado(codigo);
                });

                $('#aceptar-btn').click(function() {
                    location.reload();
                });

                function capturarDato() {
                    return $('#codigo-documento').val();
                }

                function limpiarModal() {
                    $('#resultado-content').html('');
                    $('#resultado-puntaje').text('');
                    $('#rating-estrellas').html('');
                    $('#min-puntaje').text('');
                    $('#max-puntaje').text('');
                    $('#codigo-ingresado').text('');
                    $('#info-usuario').text('');
                    $('#info-fecha').text('');
                    $('#info-hora').text('');
                    $('#info-busqueda').hide();
                }

                function mostrarEstrellas(puntaje) {
                    let html = '';
                    for (let i = 1; i <= 5; i++) {
                        html += (i <= puntaje) ?
                            '<i class="bi bi-star-fill estrella activa"></i>' :
                            '<i class="bi bi-star estrella"></i>';
                    }
                    $('#rating-estrellas').html(html);
                }

                function mostrarResultado(codigo) {
                    $.ajax({
                        type: 'GET',
                        url: '/buscar-resultados',
                        data: {
                            codigo: codigo
                        },
                        dataType: 'json',
                        success: function(res) {

                            limpiarModal();

                            // ❌ No encontrado
                            if (!res || res.found === false) {
                                const msg = (res && res.message) ? res.message : 'Documento no encontrado';
                                $('#resultado-content').html(
                                    `<p class="text-danger fw-bold text-center">${msg}</p>`
                                );
                                $('#resultado-modal').modal('show');
                                return;
                            }

                            // ✅ Encontrado: mostrar info general
                            $('#codigo-ingresado').text('Código Documento: ' + codigo);
                            $('#info-usuario').text('Usuario: ' + usuarioEmail);
                            $('#info-fecha').text('Fecha evaluación: ' + (res.fecha ?? ''));
                            $('#info-hora').text('Hora evaluación: ' + (res.hora ?? ''));
                            $('#info-busqueda').show();

                            // ✅ Puntaje + min/max + estrellas
                            const puntaje = parseInt(res.puntaje ?? 0, 10);
                            const min = res.min ?? '';
                            const max = res.max ?? '';

                            $('#resultado-puntaje').text(`Puntaje obtenido: ${puntaje}`);
                            $('#min-puntaje').text(`Min: ${min}`);
                            $('#max-puntaje').text(`Max: ${max}`);

                            mostrarEstrellas(puntaje);

                            $('#resultado-modal').modal('show');
                        },
                        error: function(error) {
                            console.error('Error al buscar el resultado:', error);
                            alert('Error al buscar el resultado.');
                        }
                    });
                }
            });
        </script>

    </body>

    </html>
@endsection
