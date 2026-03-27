<?php

use App\Http\Controllers\AdministradorController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PacienteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Registro
Route::get('/registroPaciente', [AuthController::class, 'registerForm'])->name('registroPaciente');
Route::post('/registroPaciente', [AuthController::class, 'register'])->name('registroPaciente.store');

// Login
Route::get('/acceso', [AuthController::class, 'loginForm'])->name('acceso');
Route::post('/acceso', [AuthController::class, 'login'])->name('acceso.store');

// Logout
Route::post('/cerrar', [AuthController::class, 'logout'])->name('cerrar');

// Rutas protegidas con sesión iniciada
Route::middleware(['auth'])->group(function () {
    Route::resource('pacientes', PacienteController::class);

    Route::get('/admin-dashboard', [AuthController::class, 'adminDashboard'])
        ->middleware('admin')
        ->name('admin-dashboard');

    Route::resource('administradores', AdministradorController::class)
        ->middleware('admin');

    Route::resource('doctores', DoctorController::class)
        ->middleware('admin');
});