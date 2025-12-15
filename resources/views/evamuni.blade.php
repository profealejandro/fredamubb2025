@extends('layouts.app')

@section('content')
    {{-- (Opcional) Si tu layout ya carga bootstrap y jquery, lo ideal es NO volver a cargarlos aquí.
     Pero lo dejo igual porque tú lo tenías. Si te da problemas, después lo limpiamos. --}}

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        .custom-tooltip {
            --bs-tooltip-bg: #38acff;
            --bs-tooltip-color: #ffffff;
        }

        .progress-bar {
            transition: width 1s ease;
        }

        .card-criterio {
            background-color: #82c9fc;
            border-radius: 10px;
            padding: 10px;
            margin-bottom: 20px;
        }

        .card-sub {
            background-color: #b3dfff;
            border-radius: 10px;
            padding: 10px;
            margin: 10px 0 0 20px;
        }

        .card-header-mini {
            background-color: #b3dfff;
            border-radius: 10px;
            padding: 5px;
            margin-bottom: 5px;
        }

        /* === ESTRELLAS === */
        .estrella {
            font-size: 2rem;
            color: #ddd;
        }

        .estrella.activa {
            color: #f1c40f;
        }
    </style>

    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- PASAMOS EL CORREO A JS --}}
    <script>
        const usuarioEmail = "{{ Auth::user()->email }}";
    </script>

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

                <nav style="background-color: #e3f2fd; border-radius: 10px; padding: 10px;">
                    <div class="container">
                        <form>
                            @foreach ($municipalidades as $municipalidad)
                                @foreach ($municipalidad->formularios as $formulario)
                                    <div class="row">
                                        <div class="col-6">
                                            <h6>Formulario ID: {{ $formulario->id }}</h6>
                                        </div>
                                        <div class="col-6">
                                            <div class="input-group mb-3">
                                                <span class="input-group-text" id="basic-addon1">Código Documento</span>
                                                <input type="text" id="codigo-documento" class="form-control"
                                                    placeholder="Ejemplo: 1X23ATS1" aria-label="CodigoDocumento"
                                                    aria-describedby="basic-addon1">
                                            </div>
                                        </div>
                                    </div>

                                    <nav class="card-header-mini">
                                        <div class="row">
                                            <div class="col-md-8 d-flex align-items-center">
                                                <b>Preguntas</b>
                                            </div>

                                            <div class="col-md-4 d-flex align-items-center">
                                                <label>
                                                    <b>Opciones</b>
                                                    <i class="bi bi-patch-question" data-bs-toggle="tooltip"
                                                        data-bs-placement="top" data-bs-custom-class="custom-tooltip"
                                                        title="Selecciona una opción por cada pregunta/subpregunta. Cada opción tiene puntaje y el cálculo considera ponderación del criterio.">
                                                    </i>
                                                </label>
                                            </div>
                                        </div>
                                    </nav>

                                    {{-- criterios del formulario --}}
                                    @foreach ($formulario->criterios as $criterio)
                                        <span id="ponderacion-criterio{{ $criterio->id }}" style="display:none;">
                                            {{ $criterio->ponderacion }}
                                        </span>

                                        <div class="form-group">
                                            <nav class="card-criterio">
                                                <div class="row align-items-center">
                                                    <div class="col-md-12">
                                                        <label>
                                                            <b>{{ $criterio->nombre }}</b>
                                                            <i class="bi bi-patch-question" data-bs-toggle="tooltip"
                                                                data-bs-placement="top"
                                                                data-bs-custom-class="custom-tooltip"
                                                                title="Ponderación: {{ $criterio->ponderacion }}">
                                                            </i>
                                                        </label>
                                                    </div>

                                                    @foreach ($criterio->principales as $principal)
                                                        <div class="col-md-12 mt-2">
                                                            <p><b>{{ $principal->enunciado }}</b></p>

                                                            @if (!empty($principal->opciones))
                                                                <div class="mt-2">
                                                                    @foreach ($principal->opciones as $idx => $opcion)
                                                                        <div class="form-check">
                                                                            <input class="form-check-input opcion-input"
                                                                                type="radio"
                                                                                name="pregunta{{ $principal->id }}"
                                                                                id="pregunta{{ $principal->id }}-op{{ $idx }}"
                                                                                value="{{ $opcion['puntaje'] }}"
                                                                                data-pregunta-id="{{ $principal->id }}"
                                                                                data-criterio-id="{{ $criterio->id }}">
                                                                            <label class="form-check-label"
                                                                                for="pregunta{{ $principal->id }}-op{{ $idx }}">
                                                                                {{ $opcion['texto'] }}
                                                                                ({{ $opcion['puntaje'] }} pts)
                                                                            </label>
                                                                        </div>
                                                                    @endforeach
                                                                </div>
                                                            @else
                                                                <small class="text-muted">* Este criterio se evalúa mediante
                                                                    subpreguntas.</small>
                                                            @endif
                                                        </div>

                                                        @foreach ($principal->subpreguntas as $sub)
                                                            <div class="col-md-12">
                                                                <div class="card-sub">
                                                                    <p class="mb-2">{{ $sub->enunciado }}</p>

                                                                    @foreach ($sub->opciones as $idx2 => $opcion2)
                                                                        <div class="form-check">
                                                                            <input class="form-check-input opcion-input"
                                                                                type="radio"
                                                                                name="pregunta{{ $sub->id }}"
                                                                                id="pregunta{{ $sub->id }}-op{{ $idx2 }}"
                                                                                value="{{ $opcion2['puntaje'] }}"
                                                                                data-pregunta-id="{{ $sub->id }}"
                                                                                data-criterio-id="{{ $criterio->id }}">
                                                                            <label class="form-check-label"
                                                                                for="pregunta{{ $sub->id }}-op{{ $idx2 }}">
                                                                                {{ $opcion2['texto'] }}
                                                                                ({{ $opcion2['puntaje'] }} pts)
                                                                            </label>
                                                                        </div>
                                                                    @endforeach

                                                                    @php
                                                                        $puntajes = collect($sub->opciones)->pluck(
                                                                            'puntaje',
                                                                        );
                                                                        $minP = $puntajes->min();
                                                                        $maxP = $puntajes->max();
                                                                    @endphp
                                                                    <span class="minmax-pregunta"
                                                                        data-pregunta-id="{{ $sub->id }}"
                                                                        data-min="{{ $minP }}"
                                                                        data-max="{{ $maxP }}"
                                                                        style="display:none;"></span>
                                                                </div>
                                                            </div>
                                                        @endforeach

                                                        @if (!empty($principal->opciones))
                                                            @php
                                                                $puntajesP = collect($principal->opciones)->pluck(
                                                                    'puntaje',
                                                                );
                                                                $minPP = $puntajesP->min();
                                                                $maxPP = $puntajesP->max();
                                                            @endphp
                                                            <span class="minmax-pregunta"
                                                                data-pregunta-id="{{ $principal->id }}"
                                                                data-min="{{ $minPP }}"
                                                                data-max="{{ $maxPP }}"
                                                                style="display:none;"></span>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </nav>
                                        </div>
                                    @endforeach

                                    <div style="text-align: center">
                                        <button type="button" class="btn btn-primary" id="evaluar-btn">Evaluar</button>
                                    </div>
                                @endforeach
                            @endforeach
                        </form>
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

    {{-- Modal --}}
    <div class="modal fade" id="resultado-modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Resultado de la Evaluación</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="d-flex">
                        <div class="col-6 d-flex flex-column justify-content-center align-items-center">
                            <img src="img/dq.gif" alt="GIF" style="width: 150px; height: 150px;">
                        </div>
                        <div class="col-6 d-flex flex-column justify-content-center align-items-center">
                            <h6 id="codigo-ingresado"></h6>

                            {{-- NUEVO: correo + fecha/hora (2 líneas) --}}
                            <p id="info-usuario" class="mb-1"></p>
                            <p id="info-fecha" class="mb-1"></p>
                            <p id="info-hora" class="mb-2"></p>

                            <h5 id="resultado-suma"></h5>

                            <!-- === ESTRELLAS === -->
                            <div id="rating-estrellas" class="mt-2 text-center"></div>
                        </div>
                    </div>

                    <div class="row justify-content-between">
                        <div class="col d-flex justify-content-center">
                            <b id="cero-porciento" style="text-align: center"></b>
                        </div>

                        <div class="col-6">
                            <div class="progress">
                                <div id="progress-bar" class="progress-bar" role="progressbar" style="width: 0%;"
                                    aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                        </div>

                        <div class="col d-flex justify-content-center">
                            <b id="cien-porciento" style="text-align: center"></b>
                        </div>
                    </div>
                </div>

                <div class="modal-footer d-flex justify-content-center">
                    <button type="button" class="btn btn-primary" id="guardar-btn"
                        data-formulario-id="{{ $formulario->id ?? '' }}">Guardar</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        $(document).ready(function() {
            $('[data-bs-toggle="tooltip"]').tooltip();

            $('#evaluar-btn').click(function() {

                // ✅ VALIDAR CÓDIGO DOCUMENTO
                const codigoDocumento = $('#codigo-documento').val().trim();
                if (codigoDocumento === '') {
                    alert('Debe ingresar el Código del Documento antes de evaluar.');
                    $('#codigo-documento').focus();
                    return;
                }

                // ✅ VALIDAR PREGUNTAS
                const validacion = validarPreguntasMarcadas();
                if (!validacion.ok) {
                    alert(`Te faltan ${validacion.faltan} pregunta(s) por responder.`);

                    if (validacion.primeraNoRespondida && validacion.primeraNoRespondida.length) {
                        $('html, body').animate({
                            scrollTop: validacion.primeraNoRespondida.offset().top - 120
                        }, 400);
                    }
                    return;
                }

                // ✅ TODO OK
                calcularSuma();
                mostrarCodigo();
                mostrarInfoUsuario();
                mostrarFechaHora();
            });


            $('#guardar-btn').click(function() {
                guardarResultado();
            });

            function roundHalfUp(x) {
                return Math.floor(x + 0.5);
            }

            function mostrarEstrellas(puntaje) {
                let html = '';
                for (let i = 1; i <= 5; i++) {
                    if (i <= puntaje) {
                        html += '<i class="bi bi-star-fill estrella activa"></i>';
                    } else {
                        html += '<i class="bi bi-star estrella"></i>';
                    }
                }
                $('#rating-estrellas').html(html);
            }

            // Valida que cada pregunta/subpregunta tenga un radio marcado
            function validarPreguntasMarcadas() {
                const nombres = [...new Set($('.opcion-input').map(function() {
                    return $(this).attr('name');
                }).get())];

                let faltan = 0;
                let primeraNoRespondida = null;

                nombres.forEach(name => {
                    const respondida = $(`input[name="${name}"]:checked`).length > 0;
                    if (!respondida) {
                        faltan++;
                        if (!primeraNoRespondida) {
                            primeraNoRespondida = $(`input[name="${name}"]`).first();
                        }
                    }
                });

                return {
                    ok: faltan === 0,
                    faltan,
                    primeraNoRespondida
                };
            }

            function mostrarInfoUsuario() {
                $('#info-usuario').text('Usuario: ' + usuarioEmail);
            }

            function mostrarFechaHora() {
                const ahora = new Date();
                const fecha = ahora.toLocaleDateString('es-CL');
                const hora = ahora.toLocaleTimeString('es-CL');

                $('#info-fecha').text('Fecha evaluación: ' + fecha);
                $('#info-hora').text('Hora evaluación: ' + hora);
            }

            function calcularSuma() {
                let totalPonderado = 0;
                let totalPonderacion = 0;

                $('span[id^="ponderacion-criterio"]').each(function() {
                    const criterioId = $(this).attr('id').replace('ponderacion-criterio', '');
                    const ponderacion = parseFloat($(this).text());

                    const seleccionados = $(`input.opcion-input:checked[data-criterio-id="${criterioId}"]`);
                    if (seleccionados.length === 0) return;

                    let sumaElegida = 0;
                    let sumaMin = 0;
                    let sumaMax = 0;

                    seleccionados.each(function() {
                        const preguntaId = $(this).data('pregunta-id');
                        const elegido = parseFloat($(this).val());

                        const minMaxEl = $(`.minmax-pregunta[data-pregunta-id="${preguntaId}"]`);
                        const minP = parseFloat(minMaxEl.data('min'));
                        const maxP = parseFloat(minMaxEl.data('max'));

                        sumaElegida += elegido;
                        sumaMin += minP;
                        sumaMax += maxP;
                    });

                    let scoreCriterioRaw = 1;
                    if (sumaMax > sumaMin) {
                        scoreCriterioRaw = 1 + 4 * ((sumaElegida - sumaMin) / (sumaMax - sumaMin));
                    }

                    let scoreCriterio = roundHalfUp(scoreCriterioRaw);
                    scoreCriterio = Math.max(1, Math.min(5, scoreCriterio));

                    totalPonderado += scoreCriterio * ponderacion;
                    totalPonderacion += ponderacion;
                });

                const scoreFinalRaw = (totalPonderacion > 0) ? (totalPonderado / totalPonderacion) : 1;
                let scoreFinal = roundHalfUp(scoreFinalRaw);
                scoreFinal = Math.max(1, Math.min(5, scoreFinal));

                const porcentaje = (scoreFinal / 5) * 100;

                $('#cero-porciento').text(`Min: 1`);
                $('#cien-porciento').text(`Max: 5`);
                $('#resultado-suma').text(`Puntaje Obtenido: ${scoreFinal} / 5`);

                mostrarEstrellas(scoreFinal);

                $('#progress-bar').animate({
                    width: porcentaje + '%'
                }, 1000);

                $('#resultado-modal').modal('show');
            }

            function mostrarCodigo() {
                const codigo = $('#codigo-documento').val();
                $('#codigo-ingresado').text("Código Documento: " + codigo);
            }

            function guardarResultado() {
                const formularioId = $('#guardar-btn').data('formulario-id');

                const puntajeTexto = $('#resultado-suma').text().split(' ')[2];
                const puntaje = Math.round(parseFloat(puntajeTexto));

                const codigoDocumento = $('#codigo-documento').val();

                const minTexto = $('#cero-porciento').text().split(' ')[1];
                const maxTexto = $('#cien-porciento').text().split(' ')[1];
                const min = Math.round(parseFloat(minTexto));
                const max = Math.round(parseFloat(maxTexto));

                const csrfToken = $('meta[name="csrf-token"]').attr('content');

                $.ajax({
                    method: 'POST',
                    url: '/guardar-resultados',
                    data: {
                        _token: csrfToken,
                        formularioId: formularioId,
                        puntaje: puntaje,
                        codigoDocumento: codigoDocumento,
                        min: min,
                        max: max,
                    },
                    success: function(response) {
                        alert('Resultado guardado con éxito');
                        window.location.href = '/usuario';
                    },
                    error: function(error) {
                        console.error('Error al guardar el resultado:', error);
                        alert('Error :(');
                        window.location.href = '/usuario';
                    }
                });
            }
        });
    </script>
@endsection
