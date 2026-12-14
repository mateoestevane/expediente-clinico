<?php

namespace App\Http\Controllers;

use App\Models\Bitacora;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UsuarioController extends Controller
{
    public function index(Request $request): View
    {
        return view('usuarios.index', [
            'usuarios' => User::deMiClinica()->orderBy('nombre')->paginate(20),
            'clinica' => $request->user()->clinica,
        ]);
    }

    public function create(): View
    {
        return view('usuarios.formulario', ['usuario' => new User]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $this->validar($request);
        $clinica = $request->user()->clinica;
        if ($datos['activo']) {
            $clinica->exigirCupo('usuarios', 'nombre');
            if ($datos['rol'] === 'medico') {
                $clinica->exigirCupo('medicos', 'rol');
            }
        }
        $usuario = User::create($datos + ['clinica_id' => $clinica->id]);
        Bitacora::registrar('crear_usuario', null, $usuario->nombre.' ('.User::ROLES[$usuario->rol].')');

        return redirect()->route('usuarios.index')->with('mensaje', 'Usuario registrado.');
    }

    public function edit(User $usuario): View
    {
        return view('usuarios.formulario', compact('usuario'));
    }

    public function update(Request $request, User $usuario): RedirectResponse
    {
        $datos = $this->validar($request, $usuario);
        if (empty($datos['contrasena'])) {
            unset($datos['contrasena']);
        }
        if ($usuario->id === $request->user()->id) {
            $datos['rol'] = 'administrador';
            $datos['activo'] = true;
        }

        // Solo cuenta contra el plan lo que cambia: activar una cuenta o volverla médico.
        $clinica = $request->user()->clinica;
        if ($datos['activo'] && ! $usuario->activo) {
            $clinica->exigirCupo('usuarios', 'activo');
        }
        if ($datos['activo'] && $datos['rol'] === 'medico' && ! ($usuario->activo && $usuario->rol === 'medico')) {
            $clinica->exigirCupo('medicos', 'rol');
        }

        $usuario->update($datos);
        Bitacora::registrar('editar_usuario', null, $usuario->nombre);

        return redirect()->route('usuarios.index')->with('mensaje', 'Usuario actualizado.');
    }

    private function validar(Request $request, ?User $usuario = null): array
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:150'],
            'correo' => ['required', 'email', 'max:255', Rule::unique('usuarios', 'correo')->ignore($usuario?->id)],
            'contrasena' => [$usuario ? 'nullable' : 'required', 'string', 'min:8'],
            'rol' => ['required', Rule::in(array_keys(User::ROLES))],
            'cedula_profesional' => ['nullable', 'string', 'max:30'],
            'especialidad' => ['nullable', 'string', 'max:100'],
            'activo' => ['required', 'boolean'],
        ]);
        $datos['activo'] = (bool) $datos['activo'];

        return $datos;
    }
}
