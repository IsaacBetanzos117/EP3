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
        <h1>EDITAR PACIENTE: {{ $paciente->nombre }}</h1> <!-- $paciente->nombre accede al nombre del paciente -->
        <form action="{{ route('pacientes.update') }}" method="POST">
            <!-- Uso obligatorio para la actualización -->
            @csrf
            @method('PUT')
            <input type="text" name="name" value="{{ $paciente->nombre }}" placeholder="Nombre">
            <br><br>
            <input type="text" name="paternal_last_name" value="{{ $paciente->apellido_paterno }}" placeholder="Apellido_paterno">
            <br><br>
            <input type="text" name="maternal_last_name" value="{{ $paciente->apellido_materno }}" placeholder="Apellido_materno">
            <br><br>

            <button type="submit" class="btn btn-success">
                Guardar.
            </button>
            <div class="d-flex justify-content-end">
                <a href="{{ route('pacientes.index') }}" class="btn btn-danger">
                    Volver.
                </a>
            </div>
        </form>
    @endsection
</body>
</html>