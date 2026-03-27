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
        <h1>EDITAR DOCTORES: {{ $doctor->nombre }}</h1> <!-- $doctor->nombre accede al nombre del doctor -->
        <form action=" {{ route('doctores.update') }}" method="POST">
            <!-- Uso obligatorio para la actualización. -->
            @csfr
            @method('PUT')
            <input type="text" name="nombre" value="{{ $doctor-> }}" placeholder="Nombre">
            <br><br>
            <input type="text" name="apellido_paterno" value="{{ $doctor-> }}" placeholder="Apellido_paterno">
            <br><br>
            <input type="text" name="apellido_materno" value="{{ $doctor-> }}" placeholder="Apellido_materno">
            <br><br>
            <input type="text" name="universidad" value="{{ $doctor-> }}" placeholder="Universiad">
            <br><br>

            <button type="submit" class="btn btn-success">
                Guardar.
            </button>
            <div class="d-flex justify-content-end">
                <a href="{{ route('doctores.index') }}" class="btn btn-danger">
                    Volver
                </a>
            </div>
        </form>
    @endsection
</body>
</html>