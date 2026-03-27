<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de pacientes.</title>
</head>
<body>
    @extends('layouts.app')
    @section('content')
        <h1>PACIENTES EXISTENTES</h1>

        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('pacientes.create') }}" class="btn btn-success me-3">Nuevo paciente</a>

            <form action="{{ route('cerrar') }}" method="POST" class="me-3">
                @csrf
                <button class="btn btn-danger">Cerrar sesión</button>
            </form>

            @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin-dashboard') }}" class="btn btn-secondary">Panel Admin</a>
            @endif
        </div>

        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>NOMBRE</th>
                    <th>APELLIDO PATERNO</th>
                    <th>APELLIDO MATERNO</th>
                    <th>CORREO</th>
                    <th>ACCIONES</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pacientes as $paciente)
                    <tr>
                        <td>{{ $paciente->id }}</td>
                        <td>{{ $paciente->name }}</td>
                        <td>{{ $paciente->paternal_last_name }}</td>
                        <td>{{ $paciente->maternal_last_name }}</td>
                        <td>{{ $paciente->email }}</td>
                        <td class="d-flex gap-2">
                            <a href="{{ route('pacientes.edit', $paciente) }}" class="btn btn-warning">Editar</a>

                            <form action="{{ route('pacientes.destroy', $paciente) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger" onclick="return confirm('¿Eliminar el registro?')">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endsection
</body>
</html>