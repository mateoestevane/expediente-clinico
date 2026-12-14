<?php

namespace App\Http\Controllers;

use App\Models\Bitacora;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BitacoraController extends Controller
{
    public function index(Request $request): View
    {
        $filtros = $request->validate([
            'usuario_id' => ['nullable', 'integer'],
            'accion' => ['nullable', Rule::in(array_keys(Bitacora::ACCIONES))],
        ]);

        return view('bitacora.index', [
            'registros' => Bitacora::with(['usuario', 'paciente'])
                ->when($filtros['usuario_id'] ?? null, fn ($q, $id) => $q->where('usuario_id', $id))
                ->when($filtros['accion'] ?? null, fn ($q, $accion) => $q->where('accion', $accion))
                ->latest('created_at')->latest('id')->paginate(30)->withQueryString(),
            'usuarios' => User::deMiClinica()->orderBy('nombre')->get(),
            'filtros' => $filtros,
        ]);
    }
}
