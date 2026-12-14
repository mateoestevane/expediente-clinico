<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Un administrador solo puede abrir cuentas de su propia clínica.
        Route::bind('usuario', fn (string $valor) => User::deMiClinica()->findOrFail($valor));
    }
}
