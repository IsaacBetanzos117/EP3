<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paciente extends Model
{
    // Indicar los campos que si se pueden llenar.
    protected $table = 'pacientes';
    protected $fillable = ['nombre', 'apellido_paterno', 'apellido_materno'];
}
