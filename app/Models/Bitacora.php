<?php

namespace App\Models;

use App\Models\Concerns\PerteneceAClinica;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

class Bitacora extends Model
{
    use PerteneceAClinica;

    public const UPDATED_AT = null;

    public const ACCIONES = [
        'ver_expediente' => 'Consultó expediente',
        'crear_paciente' => 'Registró paciente',
        'editar_paciente' => 'Editó datos del paciente',
        'actualizar_antecedentes' => 'Actualizó antecedentes',
        'registrar_consulta' => 'Registró consulta',
        'ver_consulta' => 'Consultó nota clínica',
        'imprimir_receta' => 'Imprimió receta',
        'crear_usuario' => 'Creó cuenta de personal',
        'editar_usuario' => 'Editó cuenta de personal',
    ];

    protected $table = 'bitacora';

    protected $fillable = ['clinica_id', 'usuario_id', 'paciente_id', 'accion', 'descripcion', 'ip'];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }

    public static function registrar(string $accion, ?Paciente $paciente = null, ?string $descripcion = null): void
    {
        $usuario = Auth::guard('web')->user();
        if (! $usuario) {
            return;
        }
        static::create([
            'clinica_id' => $usuario->clinica_id,
            'usuario_id' => $usuario->id,
            'paciente_id' => $paciente?->id,
            'accion' => $accion,
            'descripcion' => $descripcion,
            'ip' => request()->ip(),
        ]);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class);
    }

    public function etiqueta(): string
    {
        return self::ACCIONES[$this->accion] ?? $this->accion;
    }
}
