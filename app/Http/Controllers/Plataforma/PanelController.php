<?php

namespace App\Http\Controllers\Plataforma;

use App\Http\Controllers\Controller;
use App\Models\Clinica;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Panel del dueño de la plataforma. A propósito solo usa las tablas `clinicas`
 * y `usuarios` (cuentas): nunca consulta pacientes, citas ni consultas.
 */
class PanelController extends Controller
{
    public function index(Request $request): View
    {
        $filtros = $request->validate([
            'buscar' => ['nullable', 'string', 'max:100'],
            'plan' => ['nullable', Rule::in(array_keys(config('planes.planes')))],
            'estado' => ['nullable', Rule::in(['activa', 'suspendida'])],
        ]);

        $clinicas = Clinica::query()
            ->withCount([
                'usuarios',
                'usuarios as administradores_count' => fn ($q) => $q->where('rol', 'administrador'),
                'usuarios as medicos_count' => fn ($q) => $q->where('rol', 'medico'),
                'usuarios as recepcion_count' => fn ($q) => $q->where('rol', 'recepcion'),
            ])
            ->when($filtros['buscar'] ?? null, fn ($q, $texto) => $q->where('nombre', 'like', "%{$texto}%"))
            ->when($filtros['plan'] ?? null, fn ($q, $plan) => $q->where('plan', $plan))
            ->when(($filtros['estado'] ?? null) === 'activa', fn ($q) => $q->where('activa', true))
            ->when(($filtros['estado'] ?? null) === 'suspendida', fn ($q) => $q->where('activa', false))
            ->latest()->paginate(25)->withQueryString();

        // Altas de clínicas en los últimos 6 meses.
        $desde = now()->startOfMonth()->subMonths(5);
        $altas = Clinica::where('created_at', '>=', $desde)->pluck('created_at')
            ->countBy(fn ($fecha) => Carbon::parse($fecha)->format('Y-m'));
        $meses = collect(range(0, 5))->map(function (int $i) use ($desde, $altas) {
            $mes = $desde->copy()->addMonths($i);

            return ['etiqueta' => ucfirst($mes->translatedFormat('M Y')), 'total' => $altas[$mes->format('Y-m')] ?? 0];
        });

        return view('plataforma.panel', [
            'clinicas' => $clinicas,
            'filtros' => $filtros,
            'meses' => $meses,
            'planes' => config('planes.planes'),
            'totales' => [
                'clinicas' => Clinica::count(),
                'activas' => Clinica::where('activa', true)->count(),
                'nuevas30' => Clinica::where('created_at', '>=', now()->subDays(30))->count(),
                'cuentas' => User::count(),
            ],
            'porPlan' => Clinica::selectRaw('plan, count(*) as total')->groupBy('plan')->pluck('total', 'plan'),
        ]);
    }

    public function show(Clinica $clinica): View
    {
        return view('plataforma.clinica', [
            'clinica' => $clinica,
            'cuentas' => $clinica->usuarios()->orderBy('rol')->orderBy('nombre')->get(['id', 'nombre', 'correo', 'rol', 'activo', 'created_at']),
            'alLimite' => $clinica->recursosAlLimite(),
            'recursos' => config('planes.recursos'),
            'planes' => config('planes.planes'),
        ]);
    }

    public function update(Request $request, Clinica $clinica): RedirectResponse
    {
        $datos = $request->validate([
            'plan' => ['required', Rule::in(array_keys(config('planes.planes')))],
            'activa' => ['required', 'boolean'],
        ]);
        $clinica->update($datos);

        return back()->with('mensaje', 'Clínica actualizada.');
    }
}
