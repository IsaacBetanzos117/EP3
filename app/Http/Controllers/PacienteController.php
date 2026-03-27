<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class PacienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Obtener todos los registros de pacientes, obtener datos y enviar a la vista.
        $pacientes = User::where('role', 'patient')->get();; // devuelve una colección (como un arreglo elegante de objetos).
        // Se manda la variable de los registros a la vista.
        return view('pacientes.index', compact('pacientes'));
        /*
        compact('pacientes') es ['pacientes' => $pacientes] pero de otra forma y solo elegante.
        en compac va la variable
        
        pacientes es la carpeta en la vista
        index es el archivo index.blade.php
        Laravel usa punto como separador de carpetas.
        */
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Retorna la vista a la carpeta "pacientes" y al archivo create.
        return view('pacientes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Acción de guardado en la BD.
        $request->validate([
            'name' => 'required',
            'paternal_last_name' => 'required',
            'maternal_last_name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|confirmed|min:8',
        ]);

        User::create([
            'name' => $request->name,
            'paternal_last_name' => $request->paternal_last_name,
            'maternal_last_name' => $request->maternal_last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'patient',
        ]);

        // Redirección a una ruta especifica, después de guardar, mándame a la ruta que se llama pacientes.create
        return redirect()->route('pacientes.index')
            ->with('success', 'Paciente registrado correctamente.');
        // Esta ruta Route::resource('pacientes', PacienteController::class); esta en web.php
        /*
        pacientes → es el nombre base del resource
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
    public function edit(string $paciente)
    {
        // Retornar la vista con los datos del paciente.
        return view('pacientes.edit', compact('paciente'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $paciente)
    {
        // Realizar validaciones de los campos del formulario.
        $request->validate([
            'name' => 'required',
            'paternal_last_name' => 'required',
            'maternal_last_name' => 'required',
        ]);

        $paciente->update($request->only([
            'name',
            'paternal_last_name',
            'maternal_last_name',
            'email'
        ]));

        return redirect()->route('pacientes.index')
            ->with('success', 'Actualización con éxito');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $paciente)
    {
        // Eliminación del registro.
        $paciente->delete();

        // Redireccionar al usuario.
        return redirect()->route('pacientes.index')->with('success', 'Paciente eliminado');
    }
    
}
