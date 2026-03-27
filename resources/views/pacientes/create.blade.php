<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar paciente.</title>
</head>
<body>
    @extends('layouts.app')
    @section('content')
        <h1>REGISTRAR USUARIO PACIENTE.</h1>
        <a href="{{ route('pacientes.index') }}">
            VER PACIENTES.
        </a>
        <form action="{{ route('pacientes.store') }}" method="POST"> <!-- pacientes.store acción de guardado en la BD. -->
            <!-- Protección  añadida por parte de laravel. -->
            @csrf

            <div class="input-group mb-3">  <!-- input-group mb-3 agrupa los input -->
                <span class="input-group-text" id="basic-addon1"> <i class="fa-solid fa-address-card"></i></span>
                <input type="text" name="name" placeholder="Nombre" class="form-control">
            </div>

            <div class="input-group mb-3">
                <span class="input-group-text" id="basic-addon1"></span> <i class="fa-solid fa-user"></i>
                <input type="text" name="paternal_last_name" placeholder="Apellido_paterno" class="form-control">
            </div>
            
            <div class="input-group mb-3">
                <span class="input-group-text" id="basic-addon1"></span> <i class="fa-solid fa-user"></i>
                <input type="text" name="maternal_last_name" placeholder="Apellido_materno" class="form-control">
            </div>
            
            <button type="submit" class="btn btn-primary">
                <i class="fa-solid fa-floppy-disk"></i> Guardar.
            </button>
        </form>
    @endsection
</body>
</html>