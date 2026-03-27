<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    // Indicar los campos que si se pueden llenar.
    protected $table = 'doctores';
    protected $fillable = ['cedula_profesional', 'nombre', 'apellido_paterno', 'apellido_materno', 'universidad'];
}
