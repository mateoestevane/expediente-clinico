<?php

namespace App\Models;

use App\Models\Concerns\PerteneceAClinica;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Consulta extends Model
{
    use HasFactory, PerteneceAClinica;

    protected $table = 'consultas';

    protected $fillable = ['clinica_id', 'cita_id', 'paciente_id', 'medico_id', 'fecha_hora', 'motivo_consulta', 'sintomas', 'diagnostico', 'tratamiento', 'observaciones'];

    protected function casts(): array
    {
        return ['fecha_hora' => 'datetime'];
    }

    public function cita(): BelongsTo
    {
        return $this->belongsTo(Cita::class);
    }

    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class);
    }

    public function medico(): BelongsTo
    {
        return $this->belongsTo(User::class, 'medico_id');
    }

    public function signosVitales(): HasOne
    {
        return $this->hasOne(SignosVitales::class);
    }
}
