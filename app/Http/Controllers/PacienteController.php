<?php

namespace App\Http\Controllers;

use App\Models\Bitacora;
use App\Models\Paciente;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PacienteController extends Controller
{
    public function index(Request $request): View
    {
        $buscar = trim((string) $request->query('buscar', ''));
        $pacientes = Paciente::query()->when($buscar, fn ($q) => $q->where(function ($q) use ($buscar) {
            // whereLike no distingue mayúsculas también en PostgreSQL.
            $q->whereLike('numero_expediente', "%{$buscar}%")->orWhereLike('nombre', "%{$buscar}%")
                ->orWhereLike('apellido_paterno', "%{$buscar}%")->orWhereLike('apellido_materno', "%{$buscar}%")
                ->orWhereLike('telefono', "%{$buscar}%");
        }))->orderBy('apellido_paterno')->paginate(15)->withQueryString();

        return view('pacientes.index', compact('pacientes', 'buscar'));
    }

    public function create(): View
    {
        return view('pacientes.formulario', ['paciente' => new Paciente]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validar($request);
        $request->user()->clinica->exigirCupo('pacientes', 'nombre');

        $paciente = DB::transaction(function () use ($datos) {
            $paciente = Paciente::create($datos);
            // El folio es consecutivo dentro de cada clínica: EXP-000001, EXP-000002...
            $consecutivo = Paciente::where('id', '<=', $paciente->id)->count();
            $paciente->update(['numero_expediente' => 'EXP-'.str_pad((string) $consecutivo, 6, '0', STR_PAD_LEFT)]);

            return $paciente;
        });
        Bitacora::registrar('crear_paciente', $paciente);

        return redirect()->route('pacientes.show', $paciente)->with('mensaje', 'Paciente registrado.');
    }

    public function show(Request $request, Paciente $paciente): View
    {
        $paciente->load(['citas' => fn ($q) => $q->with('medico')->latest('fecha_hora_inicio')->limit(10)]);
        if ($request->user()->rol === 'medico') {
            $paciente->load(['antecedentes', 'consultas.medico', 'consultas.signosVitales']);
            Bitacora::registrar('ver_expediente', $paciente);
        }

        return view('pacientes.show', compact('paciente'));
    }

    public function edit(Paciente $paciente): View
    {
        return view('pacientes.formulario', compact('paciente'));
    }

    public function update(Request $request, Paciente $paciente): RedirectResponse
    {
        $paciente->update($this->validar($request));
        Bitacora::registrar('editar_paciente', $paciente);

        return redirect()->route('pacientes.show', $paciente)->with('mensaje', 'Paciente actualizado.');
    }

    public function antecedentes(Request $request, Paciente $paciente): RedirectResponse
    {
        $datos = $request->validate([
            'antecedentes_personales' => ['nullable', 'string', 'max:5000'],
            'antecedentes_familiares' => ['nullable', 'string', 'max:5000'],
            'alergias' => ['nullable', 'string', 'max:5000'],
            'medicamentos_habituales' => ['nullable', 'string', 'max:5000'],
        ]);
        $paciente->antecedentes()->updateOrCreate(['paciente_id' => $paciente->id], $datos + ['actualizado_por_id' => $request->user()->id]);
        Bitacora::registrar('actualizar_antecedentes', $paciente);

        return back()->with('mensaje', 'Antecedentes actualizados.');
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'nombre' => ['required', 'string', 'max:100'],
            'apellido_paterno' => ['required', 'string', 'max:100'],
            'apellido_materno' => ['nullable', 'string', 'max:100'],
            'fecha_nacimiento' => ['required', 'date', 'before_or_equal:today'],
            'sexo' => ['nullable', 'in:femenino,masculino,otro,no_especificado'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'correo' => ['nullable', 'email', 'max:255'],
            'contacto_emergencia_nombre' => ['nullable', 'string', 'max:150'],
            'contacto_emergencia_telefono' => ['nullable', 'string', 'max:30'],
        ]);
    }
}
