<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro.</title>
</head>
<body>
    @extends('layouts.app')
    @section('content')
        <h1>REGISTRO DE USUARIO</h1>

        <form action="{{ route('registroPaciente.store') }}" method="POST">
            @csrf

            <input type="text" name="name" placeholder="Nombre" class="form-control" required>
            <br>

            <input type="text" name="paternal_last_name" placeholder="Apellido paterno" class="form-control" required>
            <br>

            <input type="text" name="maternal_last_name" placeholder="Apellido materno" class="form-control" required>
            <br>

            <input type="email" name="email" placeholder="Correo" class="form-control" required>
            <br>

            <input type="password" name="password" placeholder="Contraseña" class="form-control" required>
            <br>

            <input type="password" name="password_confirmation" placeholder="Confirmar contraseña" class="form-control" required>
            <br>

            <div class="form-check">
                <input type="checkbox" name="role_admin" value="1" class="form-check-input" id="role_admin">
                <label for="role_admin" class="form-check-label">Registrar como administrador</label>
            </div>

            <br>
            <button type="submit" class="btn btn-success">Guardar</button>
        </form>
    @endsection
</body>
</html>