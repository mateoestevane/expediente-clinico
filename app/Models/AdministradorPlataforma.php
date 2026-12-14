<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

/** Dueño u operador de la plataforma. No pertenece a ninguna clínica. */
class AdministradorPlataforma extends Authenticatable
{
    protected $table = 'administradores_plataforma';

    protected $fillable = ['nombre', 'correo', 'contrasena'];

    protected $hidden = ['contrasena', 'remember_token'];

    public function getAuthPasswordName(): string
    {
        return 'contrasena';
    }

    protected function casts(): array
    {
        return ['contrasena' => 'hashed'];
    }
}
