<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar doctor.</title>
</head>
<body>
    <h1>REGISTRAR USUARIO DOCTOR.</h1>
    <form action="{{ route('doctores.store') }}" method="POST"> <!-- doctores.store acción de guardado en la BD. -->
        <!-- Protección  añadida por parte de laravel. -->
        @csrf

        <input type="text" name="cedula_profesional" placeholder="Cedula_profesional">
        <br><br>
        <input type="text" name="nombre" placeholder="Nombre">
        <br><br>
        <input type="text" name="apellido_paterno" placeholder="Apellido_paterno">
        <br><br>
        <input type="text" name="apellido_materno" placeholder="Apellido_materno">
        <br><br>
        <input type="text" name="universidad" placeholder="Universidad">
        <br><br>
        
        <input type="submit" value="Guardar">
    </form>
</body>
</html>