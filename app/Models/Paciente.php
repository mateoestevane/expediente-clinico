<?php

namespace App\Models;

use App\Models\Concerns\PerteneceAClinica;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Carbon;

class Paciente extends Model
{
    use HasFactory, PerteneceAClinica;

    protected $table = 'pacientes';

    protected $fillable = ['clinica_id', 'numero_expediente', 'nombre', 'apellido_paterno', 'apellido_materno', 'fecha_nacimiento', 'sexo', 'telefono', 'correo', 'contacto_emergencia_nombre', 'contacto_emergencia_telefono'];

    public function nombreCompleto(): string
    {
        return trim("{$this->nombre} {$this->apellido_paterno} {$this->apellido_materno}");
    }

    public function edad(): ?int
    {
        return $this->fecha_nacimiento ? (int) Carbon::parse($this->fecha_nacimiento)->age : null;
    }

    public function citas(): HasMany
    {
        return $this->hasMany(Cita::class);
    }

    public function consultas(): HasMany
    {
        return $this->hasMany(Consulta::class);
    }

    public function antecedentes(): HasOne
    {
        return $this->hasOne(AntecedenteClinico::class);
    }
}
