<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Obtener todos los registros de doctores, obtener datos y enviar a la vista.
        $doctores = Doctor::where('role', 'doctor')->get(); // devuelve una colección (como un arreglo elegante de objetos).
        // Se manda la variable de los registros a la vista.
        return view('doctores.index', compact('doctores'));
        /*
        compact('doctores') es ['doctores' => $doctores] pero de otra forma y solo elegante.
        en compac va la variable
        
        doctores es la carpeta en la vista
        index es el archivo index.blade.php
        Laravel usa punto como separador de carpetas.
        */
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Retorna la vista a la carpeta "doctores" y al archico create.q
        return view('doctores.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Acción de guardado en la BD.
        Doctor::create([
            // <NombreFormulario> => $request-><NombreDB>
            'cedula_profesional' => $request->cedula_profesional,
            'nombre' => $request->nombre,
            'apellido_paterno' => $request->apellido_paterno,
            'apellido_materno' => $request->apellido_materno
        ]);

        // Redirección a una ruta especifica, después de guardar, mándame a la ruta que se llama doctores.create
        return redirect()->route('doctores.create');
        // Esta ruta Route::resource('doctores', DoctorController::class); esta en web.php
        /*
        doctores → es el nombre base del resource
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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
