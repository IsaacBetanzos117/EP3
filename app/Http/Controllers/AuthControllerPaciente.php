<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthControllerPaciente extends Controller
{
    //
    public function registerForm(){
        // Retorna la vista la carpeta auth y archivo register.blade.php
        return view('auth.register');
    }
}
