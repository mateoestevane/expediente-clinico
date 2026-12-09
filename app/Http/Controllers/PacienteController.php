<?php

namespace App\Http\Controllers;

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
            $q->where('numero_expediente', 'like', "%{$buscar}%")->orWhere('nombre', 'like', "%{$buscar}%")->orWhere('apellido_paterno', 'like', "%{$buscar}%");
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
        $paciente = DB::transaction(function () use ($datos) {
            $paciente = Paciente::create($datos);
            $paciente->update(['numero_expediente' => 'EXP-'.str_pad((string) $paciente->id, 6, '0', STR_PAD_LEFT)]);

            return $paciente;
        });

        return redirect()->route('pacientes.show', $paciente)->with('mensaje', 'Paciente registrado.');
    }

    public function show(Request $request, Paciente $paciente): View
    {
        if ($request->user()->rol === 'medico') {
            $paciente->load(['antecedentes', 'consultas.medico', 'consultas.signosVitales']);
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
