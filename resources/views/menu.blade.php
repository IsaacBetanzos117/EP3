<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menú - Consultorio dental</title>
</head>
<body>
    <h1>Menú principal.</h1>

    <ul>
        <li><a href="{{ route('pacientes.index') }}">Pacientes.</a></li>
        <li><a href="{{ route('doctores.index') }}">Doctores.</a></li>
        <li><a href="{{ route('administradores.index') }}">Administradores.</a></li>
    </ul>
</body>
</html>