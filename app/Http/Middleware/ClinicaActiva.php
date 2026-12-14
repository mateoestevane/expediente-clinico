<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Cierra la sesión si la cuenta o su clínica fueron desactivadas mientras
 * el usuario estaba dentro (por ejemplo, si la plataforma suspendió la clínica).
 */
class ClinicaActiva
{
    public function handle(Request $request, Closure $next): Response
    {
        $usuario = $request->user();
        if ($usuario && (! $usuario->activo || ! $usuario->clinica?->activa)) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'correo' => $usuario->activo ? 'La cuenta de la clínica está suspendida. Contacta al soporte de la plataforma.' : 'Tu cuenta está desactivada.',
            ]);
        }

        return $next($request);
    }
}
