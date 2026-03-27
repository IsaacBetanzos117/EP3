<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de administradores.</title>
</head>
<body>
    <h1>ADMINISTRADORES EXISTENTES.</h1>
    <!-- la ruta es la del archivo web.php Route::resource('administradores', AdministradorController::class); -->
    
    <a href="{{ route('administradores.create') }}">
        Nuevo administrador.
    </a>
    <a href="{{ route('administradores.index') }}">VER ADMINISTRADORES</a>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>CEDULA PROFESIONAL</th>
                <th>NOMBRE</th>
                <th>APELLIDO PATERNO</th>
                <th>APELLIDO MATERNO</th>
                <th>FECHA ALTA</th>
                <th>ACCIONES</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($administradores as $administrador)
            <tr>
                <!-- Nombre del campo de la BD -->
                <!-- Se manejan como objetos, no arreglos -->
                <td>{{ $administrador->id }}</td>
                <th>{{ $administrador ->cedula_profesional}}</th>
                <td>{{ $administrador->nombre }}</td>
                <td>{{ $administrador->apellido_paterno }}</td>
                <td>{{ $administrador->apellido_materno }}</td>
                <td>{{ $administrador->fecha_alta }}</td>
                <td>
                    <a href="">
                        <button>EDITAR</button>
                    </a>
                    <a href="">
                        <button>ELIMINAR</button>
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>