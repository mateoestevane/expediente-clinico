<?php

namespace App\Console\Commands;

use App\Models\AdministradorPlataforma;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

/**
 * Crea (o actualiza) una cuenta para entrar al panel de la plataforma.
 * Con --desde-entorno toma los datos de PLATAFORMA_ADMIN_CORREO,
 * PLATAFORMA_ADMIN_CONTRASENA y PLATAFORMA_ADMIN_NOMBRE (para servidores sin terminal).
 */
class CrearAdministradorPlataforma extends Command
{
    protected $signature = 'plataforma:crear-admin
        {correo? : Correo para iniciar sesión}
        {--nombre= : Nombre a mostrar}
        {--desde-entorno : Tomar los datos de las variables de entorno}';

    protected $description = 'Crea una cuenta de administrador del panel de la plataforma (/plataforma)';

    public function handle(): int
    {
        if ($this->option('desde-entorno')) {
            $correo = config('plataforma.admin.correo');
            $contrasena = config('plataforma.admin.contrasena');
            $nombre = config('plataforma.admin.nombre');
        } else {
            $correo = $this->argument('correo') ?? $this->ask('Correo');
            $nombre = $this->option('nombre') ?? $this->ask('Nombre', 'Administrador de la plataforma');
            $contrasena = $this->secret('Contraseña (mínimo 10 caracteres)');
        }

        $validador = Validator::make(compact('correo', 'contrasena'), [
            'correo' => ['required', 'email'],
            'contrasena' => ['required', 'string', 'min:10'],
        ]);
        if ($validador->fails()) {
            foreach ($validador->errors()->all() as $error) {
                $this->error($error);
            }

            return self::FAILURE;
        }

        AdministradorPlataforma::updateOrCreate(['correo' => $correo], ['nombre' => $nombre, 'contrasena' => $contrasena]);
        $this->info("Listo. Entra en /plataforma/login con {$correo}.");

        return self::SUCCESS;
    }
}
