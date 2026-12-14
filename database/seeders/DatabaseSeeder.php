<?php

namespace Database\Seeders;

use App\Models\AdministradorPlataforma;
use App\Models\Clinica;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $clinica = Clinica::firstOrCreate(['slug' => 'clinica-demo'], [
            'nombre' => 'Clínica Demo', 'telefono' => '834 000 0000',
            'direccion' => 'Calle Ejemplo 123, Cd. Victoria, Tamps.', 'plan' => 'gratuito', 'activa' => true,
        ]);

        foreach (['administrador', 'recepcion', 'medico'] as $rol) {
            User::updateOrCreate(['correo' => $rol.'@clinica.test'], [
                'clinica_id' => $clinica->id,
                'nombre' => ucfirst($rol).' de prueba',
                'contrasena' => 'Password123!',
                'rol' => $rol,
                'cedula_profesional' => $rol === 'medico' ? '12345678' : null,
                'especialidad' => $rol === 'medico' ? 'Medicina general' : null,
                'activo' => true,
            ]);
        }

        // Cuenta del panel de la plataforma, solo para desarrollo local.
        // En producción se crea con: php artisan plataforma:crear-admin
        if (app()->environment(['local', 'testing'])) {
            AdministradorPlataforma::updateOrCreate(['correo' => 'plataforma@clinica.test'], [
                'nombre' => 'Dueño de la plataforma', 'contrasena' => 'Password123!',
            ]);
        }
    }
}
