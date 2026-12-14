<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Registro de quién consultó o modificó información de los pacientes.
 * Lo piden las normas de expediente clínico (NOM-004 y NOM-024 en México).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bitacora', function (Blueprint $table) {
            $table->id();
            $table->foreignId('clinica_id')->constrained('clinicas');
            $table->foreignId('usuario_id')->nullable()->constrained('usuarios');
            $table->foreignId('paciente_id')->nullable()->constrained('pacientes');
            $table->string('accion');
            $table->string('descripcion')->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['clinica_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bitacora');
    }
};
