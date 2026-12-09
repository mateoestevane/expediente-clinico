<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UsuarioController extends Controller
{
    public function index(): View
    {
        return view('usuarios.index', ['usuarios' => User::orderBy('nombre')->paginate(20)]);
    }

    public function create(): View
    {
        return view('usuarios.formulario', ['usuario' => new User]);
    }

    public function store(Request $request): RedirectResponse
    {
        User::create($this->validar($request));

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
        $usuario->update($datos);

        return redirect()->route('usuarios.index')->with('mensaje', 'Usuario actualizado.');
    }

    private function validar(Request $request, ?User $usuario = null): array
    {
        return $request->validate([
            'nombre' => ['required', 'string', 'max:150'],
            'correo' => ['required', 'email', 'max:255', Rule::unique('usuarios', 'correo')->ignore($usuario?->id)],
            'contrasena' => [$usuario ? 'nullable' : 'required', 'string', 'min:8'],
            'rol' => ['required', Rule::in(['administrador', 'recepcion', 'medico'])],
            'activo' => ['required', 'boolean'],
        ]);
    }
}
