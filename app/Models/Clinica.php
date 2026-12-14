<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class Clinica extends Model
{
    use HasFactory;

    protected $table = 'clinicas';

    protected $fillable = ['nombre', 'slug', 'telefono', 'correo_contacto', 'direccion', 'plan', 'activa'];

    protected function casts(): array
    {
        return ['activa' => 'boolean'];
    }

    public static function slugDisponible(string $nombre): string
    {
        $base = Str::slug($nombre) ?: 'clinica';
        $slug = $base;
        while (static::where('slug', $slug)->exists()) {
            $slug = $base.'-'.Str::lower(Str::random(4));
        }

        return $slug;
    }

    public function usuarios(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function datosPlan(): array
    {
        return config('planes.planes.'.$this->plan) ?? config('planes.planes.'.config('planes.predeterminado'));
    }

    public function nombrePlan(): string
    {
        return $this->datosPlan()['nombre'];
    }

    public function limite(string $recurso): ?int
    {
        return $this->datosPlan()['limites'][$recurso] ?? null;
    }

    /** Cuántos registros de un recurso tiene la clínica en este momento. */
    public function uso(string $recurso): int
    {
        return match ($recurso) {
            'usuarios' => $this->usuarios()->where('activo', true)->count(),
            'medicos' => $this->usuarios()->where('activo', true)->where('rol', 'medico')->count(),
            'pacientes' => Paciente::withoutGlobalScopes()->where('clinica_id', $this->id)->count(),
            'citas_mes' => Cita::withoutGlobalScopes()->where('clinica_id', $this->id)
                ->where('created_at', '>=', now()->startOfMonth())->count(),
        };
    }

    public function puedeAgregar(string $recurso, int $cantidad = 1): bool
    {
        $limite = $this->limite($recurso);

        return $limite === null || $this->uso($recurso) + $cantidad <= $limite;
    }

    /** Detiene la acción con un mensaje claro si el plan ya no permite más registros. */
    public function exigirCupo(string $recurso, string $campo, int $cantidad = 1): void
    {
        if (! $this->puedeAgregar($recurso, $cantidad)) {
            $descripcion = config('planes.recursos.'.$recurso, $recurso);
            throw ValidationException::withMessages([
                $campo => "Tu plan {$this->nombrePlan()} permite hasta {$this->limite($recurso)} {$descripcion}. Mejora tu plan para agregar más.",
            ]);
        }
    }

    /** Recursos en los que la clínica ya llegó al tope de su plan. */
    public function recursosAlLimite(): array
    {
        return array_values(array_filter(
            array_keys(config('planes.recursos')),
            fn (string $recurso) => $this->limite($recurso) !== null && $this->uso($recurso) >= $this->limite($recurso),
        ));
    }

    public function administradorPrincipal(): ?User
    {
        return $this->usuarios()->where('rol', 'administrador')->orderBy('id')->first();
    }
}
