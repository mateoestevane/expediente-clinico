<?php

namespace App\Http\Controllers;

use App\Models\Bitacora;
use App\Models\Cita;
use App\Models\Consulta;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ConsultaController extends Controller
{
    public function create(Request $request, Cita $cita): View
    {
        abort_unless($cita->medico_id === $request->user()->id, 403);
        abort_unless(in_array($cita->estado, ['programada', 'en_atencion'], true) && ! $cita->consulta()->exists(), 422);
        $cita->load('paciente.antecedentes');

        return view('consultas.formulario', compact('cita'));
    }

    public function store(Request $request, Cita $cita): RedirectResponse
    {
        abort_unless($cita->medico_id === $request->user()->id, 403);
        abort_unless(in_array($cita->estado, ['programada', 'en_atencion'], true) && ! $cita->consulta()->exists(), 422);
        $datos = $request->validate([
            'motivo_consulta' => ['required', 'string', 'max:5000'],
            'sintomas' => ['nullable', 'string', 'max:5000'],
            'diagnostico' => ['required', 'string', 'max:5000'],
            'tratamiento' => ['nullable', 'string', 'max:5000'],
            'observaciones' => ['nullable', 'string', 'max:5000'],
            'presion_arterial_sistolica' => ['nullable', 'integer', 'between:40,300'],
            'presion_arterial_diastolica' => ['nullable', 'integer', 'between:20,200'],
            'temperatura' => ['nullable', 'numeric', 'between:30,45'],
            'pulso' => ['nullable', 'integer', 'between:20,250'],
            'peso' => ['nullable', 'numeric', 'between:1,999'],
            'talla' => ['nullable', 'numeric', 'between:0.3,3'],
        ]);
        $consulta = DB::transaction(function () use ($cita, $datos, $request) {
            $consulta = Consulta::create([
                'cita_id' => $cita->id, 'paciente_id' => $cita->paciente_id,
                'medico_id' => $request->user()->id, 'fecha_hora' => now(),
                'motivo_consulta' => $datos['motivo_consulta'], 'sintomas' => $datos['sintomas'] ?? null,
                'diagnostico' => $datos['diagnostico'], 'tratamiento' => $datos['tratamiento'] ?? null,
                'observaciones' => $datos['observaciones'] ?? null,
            ]);
            $signos = array_intersect_key($datos, array_flip(['presion_arterial_sistolica', 'presion_arterial_diastolica', 'temperatura', 'pulso', 'peso', 'talla']));
            if (count(array_filter($signos, fn ($valor) => $valor !== null && $valor !== '')) > 0) {
                $consulta->signosVitales()->create($signos);
            }
            $cita->update(['estado' => 'finalizada']);

            return $consulta;
        });
        Bitacora::registrar('registrar_consulta', $cita->paciente);

        return redirect()->route('consultas.show', $consulta)->with('mensaje', 'Consulta registrada.');
    }

    public function show(Consulta $consulta): View
    {
        $consulta->load(['paciente', 'medico', 'signosVitales']);
        Bitacora::registrar('ver_consulta', $consulta->paciente, 'Consulta del '.$consulta->fecha_hora->format('d/m/Y'));

        return view('consultas.show', compact('consulta'));
    }

    /** Receta lista para imprimir o guardar como PDF desde el navegador. */
    public function receta(Request $request, Consulta $consulta): View
    {
        $consulta->load(['paciente.antecedentes', 'medico', 'signosVitales']);
        Bitacora::registrar('imprimir_receta', $consulta->paciente, 'Consulta del '.$consulta->fecha_hora->format('d/m/Y'));

        return view('consultas.receta', ['consulta' => $consulta, 'clinica' => $request->user()->clinica]);
    }
}
