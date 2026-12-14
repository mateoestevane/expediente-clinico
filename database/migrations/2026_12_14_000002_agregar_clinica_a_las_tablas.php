<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Convierte el sistema de una sola clínica en una plataforma con varias.
 * Cada tabla con información de una clínica guarda a qué clínica pertenece
 * (clinica_id) y la aplicación filtra siempre por la clínica del usuario.
 */
return new class extends Migration
{
    private array $tablas = ['usuarios', 'pacientes', 'citas', 'consultas'];

    public function up(): void
    {
        foreach ($this->tablas as $tabla) {
            Schema::table($tabla, function (Blueprint $table) {
                $table->foreignId('clinica_id')->nullable()->after('id')->constrained('clinicas');
                $table->index('clinica_id');
            });
        }

        Schema::table('usuarios', function (Blueprint $table) {
            $table->string('cedula_profesional')->nullable()->after('rol');
            $table->string('especialidad')->nullable()->after('cedula_profesional');
        });

        // El folio del expediente ahora es único dentro de cada clínica, no en toda la plataforma.
        Schema::table('pacientes', function (Blueprint $table) {
            $table->dropUnique(['numero_expediente']);
            $table->unique(['clinica_id', 'numero_expediente']);
        });

        // Si ya había datos de la versión de una sola clínica, se pasan a una clínica inicial.
        $hayDatos = DB::table('usuarios')->exists() || DB::table('pacientes')->exists();
        if ($hayDatos) {
            $clinicaId = DB::table('clinicas')->insertGetId([
                'nombre' => 'Clínica inicial', 'slug' => 'clinica-inicial', 'plan' => 'gratuito',
                'activa' => true, 'created_at' => now(), 'updated_at' => now(),
            ]);
            foreach ($this->tablas as $tabla) {
                DB::table($tabla)->whereNull('clinica_id')->update(['clinica_id' => $clinicaId]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('pacientes', function (Blueprint $table) {
            $table->dropUnique(['clinica_id', 'numero_expediente']);
            $table->unique('numero_expediente');
        });
        Schema::table('usuarios', function (Blueprint $table) {
            $table->dropColumn(['cedula_profesional', 'especialidad']);
        });
        foreach ($this->tablas as $tabla) {
            Schema::table($tabla, function (Blueprint $table) {
                $table->dropForeign(['clinica_id']);
                $table->dropIndex(['clinica_id']);
                $table->dropColumn('clinica_id');
            });
        }
    }
};
