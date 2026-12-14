<?php

namespace App\Support;

use Illuminate\Support\Facades\Auth;

/**
 * Indica a qué clínica pertenece la persona que tiene la sesión abierta.
 * Todo lo que se consulta o se guarda se limita a esa clínica.
 */
class Tenencia
{
    public static function clinicaId(): ?int
    {
        return Auth::guard('web')->user()?->clinica_id;
    }
}
