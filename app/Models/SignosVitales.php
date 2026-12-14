<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SignosVitales extends Model
{
    use HasFactory;

    protected $table = 'signos_vitales';

    protected $fillable = ['consulta_id', 'presion_arterial_sistolica', 'presion_arterial_diastolica', 'temperatura', 'pulso', 'peso', 'talla'];

    /** Índice de masa corporal (peso / talla²), si hay datos para calcularlo. */
    public function imc(): ?float
    {
        return $this->peso && $this->talla > 0 ? round($this->peso / ($this->talla ** 2), 1) : null;
    }
}
