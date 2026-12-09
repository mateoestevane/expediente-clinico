<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AntecedenteClinico extends Model
{
    use HasFactory;

    protected $table = 'antecedentes_clinicos';

    protected $fillable = ['paciente_id', 'actualizado_por_id', 'antecedentes_personales', 'antecedentes_familiares', 'alergias', 'medicamentos_habituales'];

    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class);
    }
}
