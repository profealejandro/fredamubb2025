@if (isset($resultado))
    <h6>Código Documento: {{ $resultado->cod_documento }}</h6>
    <p>Cod. Formulario Aplicado: {{ $resultado->formulario_id }}</p>
    <h5>Puntaje Obtenido: {{ $resultado->puntaje }}</h5>
    <div class="row">
        <div class="col-6">
            <div class="d-flex">
                <p class="me-2">Min:</p>
                <p>{{$resultado->min}}</p>
            </div>
        </div>
        <div class="col-6">
            <div class="d-flex">
                <p class="me-2">Max:</p>
                <p>{{$resultado->max}}</p>
            </div>
        </div>
    </div>
    
@else
    <h5>Documento no encontrado</h5>
    
@endif
