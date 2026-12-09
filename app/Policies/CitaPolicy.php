<?php

namespace App\Policies;

use App\Models\Cita;
use App\Models\User;

class CitaPolicy
{
    /**
     * Solo el médico asignado a la cita puede iniciar su atención.
     */
    public function iniciar(User $user, Cita $cita): bool
    {
        return $cita->medico_id === $user->id;
    }
}
