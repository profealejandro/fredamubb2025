@extends('adminlte::page')

@section('title', 'Lista de Usuarios')

@section('content_header')
    <h1>Usuarios</h1>
@stop

@section('content')
    <div class="card-header">
        <a href="{{'usuarios/create'}}" class="btn btn-primary">Agregar Usuario</a>
    </div>

    <div class="card">
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Email</th>
                        <th>Tipo</th>
                        <th>Municipalidad</th>
                        <th>Contraseña</th>
                        <th colspan="2">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($usuarios as $usuario)
                        <tr>
                            <td>{{$usuario->id}}</td>
                            <td>{{$usuario->name}}</td>
                            <td>{{$usuario->email}}</td>
                            <td>{{$usuario->tipo}}</td>
                            <td>{{$usuario->muni}}</td>
                            <td>{{ substr($usuario->password, 0, 3) . '*****' }}</td>
                            <td><a href="{{route('admin.usuarios.edit',$usuario)}}" class="btn btn-primary btn-sm">Editar</a></td>
                            <td>
                                <form action="{{route('admin.usuarios.destroy',$usuario)}}" method="POST" >
                                    @method('delete')
                                    @csrf
                                    <input type="submit" value="Eliminar" class="btn btn-danger btn-sm">
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@stop

