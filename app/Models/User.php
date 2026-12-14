<?php

namespace App\Models;

use App\Support\Tenencia;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLES = ['administrador' => 'Administrador', 'recepcion' => 'Recepción', 'medico' => 'Médico'];

    protected $table = 'usuarios';

    protected $fillable = ['clinica_id', 'nombre', 'correo', 'contrasena', 'rol', 'cedula_profesional', 'especialidad', 'activo'];

    protected $hidden = ['contrasena', 'remember_token'];

    public function getAuthPasswordName(): string
    {
        return 'contrasena';
    }

    protected function casts(): array
    {
        return ['contrasena' => 'hashed', 'activo' => 'boolean'];
    }

    public function clinica(): BelongsTo
    {
        return $this->belongsTo(Clinica::class);
    }

    /**
     * Usuarios de la misma clínica que quien tiene la sesión. Los usuarios no
     * llevan un filtro global porque el inicio de sesión los busca por correo.
     */
    public function scopeDeMiClinica(Builder $consulta): void
    {
        $consulta->where('clinica_id', Tenencia::clinicaId());
    }
}
