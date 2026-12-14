<?php

namespace App\Http\Controllers\Plataforma;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function mostrar(): View
    {
        return view('plataforma.login');
    }

    public function entrar(Request $request): RedirectResponse
    {
        $datos = $request->validate(['correo' => ['required', 'email'], 'contrasena' => ['required', 'string']]);
        if (! Auth::guard('plataforma')->attempt(['correo' => $datos['correo'], 'password' => $datos['contrasena']])) {
            return back()->withErrors(['correo' => 'Las credenciales no son válidas.'])->onlyInput('correo');
        }
        $request->session()->regenerate();

        return redirect()->intended(route('plataforma.panel'));
    }

    public function salir(Request $request): RedirectResponse
    {
        Auth::guard('plataforma')->logout();
        $request->session()->regenerateToken();

        return redirect()->route('plataforma.login');
    }
}
