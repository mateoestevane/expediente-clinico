<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Paciente;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CitaController extends Controller
{
    public function index(Request $request): View
    {
        $citas = Cita::with(['paciente', 'medico'])->when($request->user()->rol === 'medico', fn ($q) => $q->where('medico_id', $request->user()->id))
            ->orderByDesc('fecha_hora_inicio')->paginate(20);

        return view('citas.index', compact('citas'));
    }

    public function create(): View
    {
        return view('citas.formulario', [
            'pacientes' => Paciente::orderBy('apellido_paterno')->get(),
            'medicos' => User::where('rol', 'medico')->where('activo', true)->orderBy('nombre')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'paciente_id' => ['required', 'exists:pacientes,id'],
            'medico_id' => ['required', 'exists:usuarios,id'],
            'fecha_hora_inicio' => ['required', 'date', 'after_or_equal:now'],
            'fecha_hora_fin' => ['required', 'date', 'after:fecha_hora_inicio'],
            'motivo_breve' => ['nullable', 'string', 'max:255'],
        ]);
        $medico = User::findOrFail($datos['medico_id']);
        if ($medico->rol !== 'medico' || ! $medico->activo) {
            throw ValidationException::withMessages(['medico_id' => 'Selecciona un médico activo.']);
        }
        $datos['fecha_hora_inicio'] = Carbon::parse($datos['fecha_hora_inicio']);
        $datos['fecha_hora_fin'] = Carbon::parse($datos['fecha_hora_fin']);
        $solapada = Cita::where('medico_id', $medico->id)->where('estado', '!=', 'cancelada')
            ->where('fecha_hora_inicio', '<', $datos['fecha_hora_fin'])
            ->where('fecha_hora_fin', '>', $datos['fecha_hora_inicio'])->exists();
        if ($solapada) {
            throw ValidationException::withMessages(['fecha_hora_inicio' => 'El médico ya tiene una cita en ese horario.']);
        }
        Cita::create($datos + ['creado_por_id' => $request->user()->id, 'estado' => 'programada']);

        return redirect()->route('citas.index')->with('mensaje', 'Cita programada.');
    }

    public function cancelar(Cita $cita): RedirectResponse
    {
        abort_unless($cita->estado === 'programada', 422);
        $cita->update(['estado' => 'cancelada']);

        return back()->with('mensaje', 'Cita cancelada.');
    }

    public function iniciar(Cita $cita): RedirectResponse
    {
        Gate::authorize('iniciar', $cita);
        abort_unless($cita->estado === 'programada', 422);
        $cita->update(['estado' => 'en_atencion']);

        return redirect()->route('consultas.create', $cita);
    }
}
