<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_la_portada_publica_invita_a_registrar_una_clinica(): void
    {
        $this->get('/')->assertOk()->assertSee('Registrar mi clínica');
    }
}
