<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function mostrar(): View
    {
        return view('auth.login');
    }

    public function entrar(Request $request): RedirectResponse
    {
        $datos = $request->validate(['correo' => ['required', 'email'], 'contrasena' => ['required', 'string']]);
        if (! Auth::guard('web')->attempt(['correo' => $datos['correo'], 'password' => $datos['contrasena'], 'activo' => true])) {
            return back()->withErrors(['correo' => 'Las credenciales no son válidas.'])->onlyInput('correo');
        }
        if (! Auth::guard('web')->user()->clinica?->activa) {
            Auth::guard('web')->logout();

            return back()->withErrors(['correo' => 'La cuenta de la clínica está suspendida. Contacta al soporte de la plataforma.'])->onlyInput('correo');
        }
        $request->session()->regenerate();

        return redirect()->intended(route('inicio'));
    }

    public function salir(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
