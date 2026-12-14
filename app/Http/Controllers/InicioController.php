<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Consulta;
use App\Models\Paciente;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InicioController extends Controller
{
    public function index(Request $request): RedirectResponse
    {
        return redirect()->route('inicio.'.$request->user()->rol);
    }

    public function administrador(Request $request): View
    {
        $clinica = $request->user()->clinica;

        return view('administrador', [
            'clinica' => $clinica,
            'pacientes' => Paciente::count(),
            'citasHoy' => Cita::whereDate('fecha_hora_inicio', today())->count(),
            'usuarios' => User::deMiClinica()->where('activo', true)->count(),
            'citas' => Cita::with(['paciente', 'medico'])->whereDate('fecha_hora_inicio', today())->orderBy('fecha_hora_inicio')->limit(8)->get(),
            'recursos' => config('planes.recursos'),
            'sinPersonal' => ! User::deMiClinica()->where('rol', '!=', 'administrador')->exists(),
        ]);
    }

    public function recepcion(): View
    {
        return view('recepcion', [
            'programadas' => Cita::whereDate('fecha_hora_inicio', today())->where('estado', 'programada')->count(),
            'enAtencion' => Cita::whereDate('fecha_hora_inicio', today())->where('estado', 'en_atencion')->count(),
            'finalizadas' => Cita::whereDate('fecha_hora_inicio', today())->where('estado', 'finalizada')->count(),
            'citas' => Cita::with(['paciente', 'medico'])->whereDate('fecha_hora_inicio', today())->orderBy('fecha_hora_inicio')->get(),
        ]);
    }

    public function medico(Request $request): View
    {
        $citas = Cita::with('paciente')->where('medico_id', $request->user()->id)->whereDate('fecha_hora_inicio', today())->orderBy('fecha_hora_inicio')->get();

        return view('medico', [
            'citas' => $citas,
            'pendientes' => $citas->whereIn('estado', ['programada', 'en_atencion'])->count(),
            'finalizadas' => Consulta::where('medico_id', $request->user()->id)->whereDate('fecha_hora', today())->count(),
        ]);
    }
}
