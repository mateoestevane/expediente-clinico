<?php

namespace App\Models;

use App\Models\Concerns\PerteneceAClinica;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Cita extends Model
{
    use HasFactory, PerteneceAClinica;

    protected $table = 'citas';

    protected $fillable = ['clinica_id', 'paciente_id', 'medico_id', 'creado_por_id', 'fecha_hora_inicio', 'fecha_hora_fin', 'estado', 'motivo_breve'];

    protected function casts(): array
    {
        return ['fecha_hora_inicio' => 'datetime', 'fecha_hora_fin' => 'datetime'];
    }

    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class);
    }

    public function medico(): BelongsTo
    {
        return $this->belongsTo(User::class, 'medico_id');
    }

    public function consulta(): HasOne
    {
        return $this->hasOne(Consulta::class);
    }
}
