<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Administrador extends Model
{
    // Indicar los campos que si se pueden llenar.
    protected $table = 'administradores';
    protected $fillable = ['cedula_profesional', 'nombre', 'apellido_paterno', 'apellido_materno'];
}
