<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BitacoraController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\ClinicaController;
use App\Http\Controllers\ConsultaController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\Plataforma\AuthController as PlataformaAuthController;
use App\Http\Controllers\Plataforma\PanelController;
use App\Http\Controllers\PortadaController;
use App\Http\Controllers\RegistroController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Parte pública: portada, registro de clínicas e inicio de sesión
|--------------------------------------------------------------------------
*/
Route::get('/', PortadaController::class)->name('portada');

Route::middleware('guest:web')->group(function (): void {
    Route::get('/registro', [RegistroController::class, 'mostrar'])->name('registro');
    Route::post('/registro', [RegistroController::class, 'registrar'])->middleware('throttle:5,1')->name('registro.guardar');
    Route::get('/login', [AuthController::class, 'mostrar'])->name('login');
    Route::post('/login', [AuthController::class, 'entrar'])->middleware('throttle:10,1')->name('login.entrar');
});

/*
|--------------------------------------------------------------------------
| Sistema de cada clínica (todo queda limitado a la clínica del usuario)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:web', 'clinica.activa'])->group(function (): void {
    Route::post('/salir', [AuthController::class, 'salir'])->name('salir');
    Route::get('/panel', [InicioController::class, 'index'])->name('inicio');
    Route::get('/inicio/administrador', [InicioController::class, 'administrador'])->middleware('rol:administrador')->name('inicio.administrador');
    Route::get('/inicio/recepcion', [InicioController::class, 'recepcion'])->middleware('rol:recepcion')->name('inicio.recepcion');
    Route::get('/inicio/medico', [InicioController::class, 'medico'])->middleware('rol:medico')->name('inicio.medico');

    Route::get('/pacientes', [PacienteController::class, 'index'])->middleware('rol:administrador,recepcion,medico')->name('pacientes.index');
    Route::get('/pacientes/crear', [PacienteController::class, 'create'])->middleware('rol:administrador,recepcion')->name('pacientes.create');
    Route::post('/pacientes', [PacienteController::class, 'store'])->middleware('rol:administrador,recepcion')->name('pacientes.store');
    Route::get('/pacientes/{paciente}', [PacienteController::class, 'show'])->middleware('rol:administrador,recepcion,medico')->name('pacientes.show');
    Route::get('/pacientes/{paciente}/editar', [PacienteController::class, 'edit'])->middleware('rol:administrador,recepcion')->name('pacientes.edit');
    Route::put('/pacientes/{paciente}', [PacienteController::class, 'update'])->middleware('rol:administrador,recepcion')->name('pacientes.update');
    Route::put('/pacientes/{paciente}/antecedentes', [PacienteController::class, 'antecedentes'])->middleware('rol:medico')->name('pacientes.antecedentes');

    Route::get('/citas', [CitaController::class, 'index'])->middleware('rol:administrador,recepcion,medico')->name('citas.index');
    Route::get('/citas/crear', [CitaController::class, 'create'])->middleware('rol:administrador,recepcion')->name('citas.create');
    Route::post('/citas', [CitaController::class, 'store'])->middleware('rol:administrador,recepcion')->name('citas.store');
    Route::patch('/citas/{cita}/cancelar', [CitaController::class, 'cancelar'])->middleware('rol:administrador,recepcion')->name('citas.cancelar');
    Route::patch('/citas/{cita}/no-asistio', [CitaController::class, 'noAsistio'])->middleware('rol:administrador,recepcion')->name('citas.no_asistio');
    Route::patch('/citas/{cita}/iniciar', [CitaController::class, 'iniciar'])->middleware('rol:medico')->name('citas.iniciar');

    Route::get('/citas/{cita}/consulta', [ConsultaController::class, 'create'])->middleware('rol:medico')->name('consultas.create');
    Route::post('/citas/{cita}/consulta', [ConsultaController::class, 'store'])->middleware('rol:medico')->name('consultas.store');
    Route::get('/consultas/{consulta}', [ConsultaController::class, 'show'])->middleware('rol:medico')->name('consultas.show');
    Route::get('/consultas/{consulta}/receta', [ConsultaController::class, 'receta'])->middleware('rol:medico')->name('consultas.receta');

    Route::get('/usuarios', [UsuarioController::class, 'index'])->middleware('rol:administrador')->name('usuarios.index');
    Route::get('/usuarios/crear', [UsuarioController::class, 'create'])->middleware('rol:administrador')->name('usuarios.create');
    Route::post('/usuarios', [UsuarioController::class, 'store'])->middleware('rol:administrador')->name('usuarios.store');
    Route::get('/usuarios/{usuario}/editar', [UsuarioController::class, 'edit'])->middleware('rol:administrador')->name('usuarios.edit');
    Route::put('/usuarios/{usuario}', [UsuarioController::class, 'update'])->middleware('rol:administrador')->name('usuarios.update');

    Route::get('/clinica', [ClinicaController::class, 'edit'])->middleware('rol:administrador')->name('clinica.edit');
    Route::put('/clinica', [ClinicaController::class, 'update'])->middleware('rol:administrador')->name('clinica.update');
    Route::get('/bitacora', [BitacoraController::class, 'index'])->middleware('rol:administrador')->name('bitacora.index');
});

/*
|--------------------------------------------------------------------------
| Panel del dueño de la plataforma (solo datos de cuenta, nunca expedientes)
|--------------------------------------------------------------------------
*/
Route::prefix('plataforma')->name('plataforma.')->group(function (): void {
    Route::middleware('guest:plataforma')->group(function (): void {
        Route::get('/login', [PlataformaAuthController::class, 'mostrar'])->name('login');
        Route::post('/login', [PlataformaAuthController::class, 'entrar'])->middleware('throttle:5,1')->name('login.entrar');
    });

    Route::middleware('auth:plataforma')->group(function (): void {
        Route::get('/', [PanelController::class, 'index'])->name('panel');
        Route::get('/clinicas/{clinica}', [PanelController::class, 'show'])->name('clinicas.show');
        Route::patch('/clinicas/{clinica}', [PanelController::class, 'update'])->name('clinicas.update');
        Route::post('/salir', [PlataformaAuthController::class, 'salir'])->name('salir');
    });
});
