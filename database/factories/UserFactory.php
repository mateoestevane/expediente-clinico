<?php

namespace Database\Factories;

use App\Models\Clinica;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<User> */
class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            // Si no se indica la clínica, los usuarios de una prueba comparten la primera que exista.
            'clinica_id' => fn () => Clinica::query()->value('id') ?? Clinica::factory(),
            'nombre' => fake()->name(),
            'correo' => fake()->unique()->safeEmail(),
            'contrasena' => 'Password123!',
            'rol' => 'recepcion',
            'activo' => true,
        ];
    }
}
