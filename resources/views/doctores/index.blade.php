<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de doctores.</title>
</head>
<body>
    <h1>DOCTORES EXISTENTES.</h1>
    <a href="{{ route('doctores.create') }}">
        Nuevo doctor.
    </a>
    <!-- la ruta es la del archivo web.php Route::resource('doctores', DoctorController::class); -->
    <a href="{{ route('doctores.index') }}">VER DOCTORES</a>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>CEDULA PROFESIONAL</th>
                <th>NOMBRE</th>
                <th>APELLIDO PATERNO</th>
                <th>APELLIDO MATERNO</th>
                <th>UNIVERSIDAD</th>
                <th>FECHA ALTA</th>
                <th>ACCIONES</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($doctores as $doctor)
            <tr>
                <!-- Nombre del campo de la BD -->
                <!-- Se manejan como objetos, no arreglos -->
                <td>{{ $doctor->id }}</td>
                <th>{{ $doctor ->cedula_profesional}}</th>
                <td>{{ $doctor->nombre }}</td>
                <td>{{ $doctor->apellido_paterno }}</td>
                <td>{{ $doctor->apellido_materno }}</td>
                <th>{{ $doctor->universidad }}</th>
                <td>{{ $doctor->fecha_alta }}</td>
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