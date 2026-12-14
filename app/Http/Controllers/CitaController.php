<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Paciente;
use App\Models\User;
use App\Support\Tenencia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CitaController extends Controller
{
    public const ESTADOS = ['programada', 'en_atencion', 'finalizada', 'cancelada', 'no_asistio'];

    public function index(Request $request): View
    {
        $esMedico = $request->user()->rol === 'medico';
        $filtros = $request->validate([
            'fecha' => ['nullable', 'date'],
            'medico_id' => ['nullable', 'integer'],
            'estado' => ['nullable', Rule::in(self::ESTADOS)],
        ]);

        $citas = Cita::with(['paciente', 'medico'])
            ->when($esMedico, fn ($q) => $q->where('medico_id', $request->user()->id))
            ->when(! $esMedico && ! empty($filtros['medico_id']), fn ($q) => $q->where('medico_id', $filtros['medico_id']))
            ->when(! empty($filtros['fecha']), fn ($q) => $q->whereDate('fecha_hora_inicio', $filtros['fecha']))
            ->when(! empty($filtros['estado']), fn ($q) => $q->where('estado', $filtros['estado']))
            ->orderByDesc('fecha_hora_inicio')->paginate(20)->withQueryString();

        return view('citas.index', [
            'citas' => $citas,
            'filtros' => $filtros,
            'medicos' => $esMedico ? collect() : User::deMiClinica()->where('rol', 'medico')->orderBy('nombre')->get(),
            'estados' => self::ESTADOS,
        ]);
    }

    public function create(Request $request): View
    {
        return view('citas.formulario', [
            'pacientes' => Paciente::orderBy('apellido_paterno')->get(),
            'medicos' => User::deMiClinica()->where('rol', 'medico')->where('activo', true)->orderBy('nombre')->get(),
            'pacienteSeleccionado' => $request->integer('paciente_id') ?: null,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $clinicaId = Tenencia::clinicaId();
        $datos = $request->validate([
            'paciente_id' => ['required', Rule::exists('pacientes', 'id')->where('clinica_id', $clinicaId)],
            'medico_id' => ['required', Rule::exists('usuarios', 'id')->where('clinica_id', $clinicaId)],
            'fecha_hora_inicio' => ['required', 'date', 'after_or_equal:now'],
            'fecha_hora_fin' => ['required', 'date', 'after:fecha_hora_inicio'],
            'motivo_breve' => ['nullable', 'string', 'max:255'],
        ]);
        $medico = User::deMiClinica()->findOrFail($datos['medico_id']);
        if ($medico->rol !== 'medico' || ! $medico->activo) {
            throw ValidationException::withMessages(['medico_id' => 'Selecciona un médico activo.']);
        }
        $request->user()->clinica->exigirCupo('citas_mes', 'fecha_hora_inicio');

        $datos['fecha_hora_inicio'] = Carbon::parse($datos['fecha_hora_inicio']);
        $datos['fecha_hora_fin'] = Carbon::parse($datos['fecha_hora_fin']);
        $solapada = Cita::where('medico_id', $medico->id)->whereNotIn('estado', ['cancelada', 'no_asistio'])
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

    public function noAsistio(Cita $cita): RedirectResponse
    {
        abort_unless($cita->estado === 'programada' && $cita->fecha_hora_inicio->isPast(), 422);
        $cita->update(['estado' => 'no_asistio']);

        return back()->with('mensaje', 'Se marcó que el paciente no asistió.');
    }

    public function iniciar(Cita $cita): RedirectResponse
    {
        Gate::authorize('iniciar', $cita);
        abort_unless($cita->estado === 'programada', 422);
        $cita->update(['estado' => 'en_atencion']);

        return redirect()->route('consultas.create', $cita);
    }
}
