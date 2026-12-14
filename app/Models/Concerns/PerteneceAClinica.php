<?php

namespace App\Models\Concerns;

use App\Models\Clinica;
use App\Support\Tenencia;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Aísla los datos de cada clínica: las consultas solo regresan registros de la
 * clínica del usuario con sesión, y los registros nuevos se guardan con ella.
 * Así un registro de otra clínica responde 404 aunque se conozca su id.
 */
trait PerteneceAClinica
{
    public static function bootPerteneceAClinica(): void
    {
        static::addGlobalScope('clinica', function (Builder $consulta) {
            if ($clinicaId = Tenencia::clinicaId()) {
                $consulta->where($consulta->getModel()->qualifyColumn('clinica_id'), $clinicaId);
            }
        });

        static::creating(function ($modelo) {
            if (empty($modelo->clinica_id)) {
                $modelo->clinica_id = Tenencia::clinicaId();
            }
        });
    }

    public function clinica(): BelongsTo
    {
        return $this->belongsTo(Clinica::class);
    }
}
