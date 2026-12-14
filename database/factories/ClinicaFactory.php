<?php

namespace Database\Factories;

use App\Models\Clinica;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Clinica> */
class ClinicaFactory extends Factory
{
    public function definition(): array
    {
        $nombre = 'Clínica '.fake()->unique()->lastName();

        return ['nombre' => $nombre, 'slug' => Str::slug($nombre).'-'.Str::lower(Str::random(4)), 'plan' => 'gratuito', 'activa' => true];
    }
}
