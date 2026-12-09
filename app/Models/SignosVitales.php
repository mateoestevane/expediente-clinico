<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SignosVitales extends Model
{
    use HasFactory;

    protected $table = 'signos_vitales';

    protected $fillable = ['consulta_id', 'presion_arterial_sistolica', 'presion_arterial_diastolica', 'temperatura', 'pulso', 'peso', 'talla'];
}
