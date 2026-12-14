<?php

namespace App\Http\Controllers;

use App\Models\Clinica;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/** Alta de una clínica nueva junto con su primer administrador. */
class RegistroController extends Controller
{
    public function mostrar(): View
    {
        return view('auth.registro');
    }

    public function registrar(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'clinica_nombre' => ['required', 'string', 'max:150'],
            'clinica_telefono' => ['nullable', 'string', 'max:30'],
            'nombre' => ['required', 'string', 'max:150'],
            'correo' => ['required', 'email', 'max:255', 'unique:usuarios,correo'],
            'contrasena' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'acepto' => ['accepted'],
        ], [
            'acepto.accepted' => 'Debes aceptar los términos y el aviso de privacidad.',
            'correo.unique' => 'Ya existe una cuenta con ese correo.',
        ]);

        $administrador = DB::transaction(function () use ($datos) {
            $clinica = Clinica::create([
                'nombre' => $datos['clinica_nombre'],
                'slug' => Clinica::slugDisponible($datos['clinica_nombre']),
                'telefono' => $datos['clinica_telefono'] ?? null,
                'correo_contacto' => $datos['correo'],
                'plan' => config('planes.predeterminado'),
                'activa' => true,
            ]);

            return User::create([
                'clinica_id' => $clinica->id,
                'nombre' => $datos['nombre'],
                'correo' => $datos['correo'],
                'contrasena' => $datos['contrasena'],
                'rol' => 'administrador',
                'activo' => true,
            ]);
        });

        Auth::guard('web')->login($administrador);
        $request->session()->regenerate();

        return redirect()->route('inicio.administrador')
            ->with('mensaje', '¡Tu clínica quedó registrada! Empieza agregando a tu personal en Usuarios.');
    }
}
