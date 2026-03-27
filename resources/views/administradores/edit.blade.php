<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar</title>
</head>
<body>
    @extends('layouts.app')
    @section('content')
        <h1>EDITAR ADMINISTRADOR: {{ $administrador->nombre }}</h1>
        <form action="{{ route('administradores.update', $administrador)}}" method="POST">
            <!-- Uso obligatorio para la actualización -->
            @csrf
            @method('PUT')
            <input type="text" name="nombre" value="{{ $administrador->nombre }}" placeholder="Nombre">
            <br><br>
            <input type="text" name="apellido_paterno" value="{{ $administrador->apellido_paterno }}" placeholder="Apellido_paterno">
            <br><br>
            <input type="text" name="apellido_materno" value="{{ $administrador->apellido_materno }}" placeholder="Apellido_materno">
            <br>

            <button type="submit">
                Guardar.
            </button>
            <div>
                <a href="{{ route('administradores.index') }}">
                    Volver.
                </a>
            </div>
        </form>
    @endsection
</body>
</html>