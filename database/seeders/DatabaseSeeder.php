<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['administrador', 'recepcion', 'medico'] as $rol) {
            User::updateOrCreate(['correo' => $rol.'@clinica.test'], [
                'nombre' => ucfirst($rol).' de prueba',
                'contrasena' => 'Password123!',
                'rol' => $rol,
                'activo' => true,
            ]);
        }
    }
}
