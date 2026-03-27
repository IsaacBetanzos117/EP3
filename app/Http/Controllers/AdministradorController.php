<?php

namespace App\Http\Controllers;

use App\Models\Administrador;
use Illuminate\Http\Request;

class AdministradorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Obtener todos los registros de administradores, obtener datos y enviar a la vista.
        $administradores = Administrador::where('role', 'admin')->get(); // devuelve una colección (como un arreglo elegante de objetos).
        // Se manda la variable de los registros a la vista.
        return view('administradores.index', compact('administradores'));
        /*
        compact('administradores') es ['administradores' => administradores] pero de otra forma y solo elegante.
        en compact va la variable
        
        administradores es la carpeta en la vista
        index es el archivo index.blade.php
        Laravel usa punto como separador de carpetas.
        */
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Retorna la vista a la carpeta "administradores" y al arhivo create, vista en resources/views
        return view('administradores.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Acción de guardado en la BD.
        Administrador::create([
            // <NombreFormulario> => $request-><NombreDB>
            'cedula_profesional' => $request->cedula_profesional,
            'nombre' => $request->nombre,
            'apellido_paterno' => $request->apellido_paterno,
            'apellido_materno' => $request->apellido_materno,
            'universidad' => $request->universidad
        ]);

        // Redirección a una ruta especifica, después de guardar, mándame a la ruta que se llama administradores.create
        return redirect()->route('administradores.create');
        // Esta ruta Route::resource('administradores', AdministradorController::class); esta en web.php
        /*
        administradores → es el nombre base del resource
        .create → es la acción del controlador
        */
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Retornar vista con los datos del administrador.
        return view('administradores.edit', compact('administrador'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Administrador $administrador)
    {
        // Realizar validaciones de los camos del formlario.
        $request->validate([
            'cedula_profesional' => 'required',
            'nombre' => 'required',
            'apellido_paterno' => 'required',
            'apellido_materno' => 'required',
        ]);

        $administrador->update($request->all());
        return redirect()->route('administradores.index')->with('success', 'Actualización con éxito');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Administrador $Administrador)
    {
        // Eliminación del registro.
        $Administrador->delete();

        // Redireccionar al usuario.
        return redirect()->route('administradores.index')->with('success', 'Administrador eliminado');
    }
}
