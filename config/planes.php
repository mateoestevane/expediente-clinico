<?php

/*
| Planes de la plataforma. Un límite en null significa "sin límite".
| Para cambiar lo que incluye el plan gratuito basta con editar estos números.
*/

return [
    'predeterminado' => 'gratuito',

    'planes' => [
        'gratuito' => [
            'nombre' => 'Gratuito',
            'precio' => 0,
            'limites' => [
                'usuarios' => 5,
                'medicos' => 2,
                'pacientes' => 100,
                'citas_mes' => 150,
            ],
        ],
        'profesional' => [
            'nombre' => 'Profesional',
            'precio' => 499,
            'limites' => [
                'usuarios' => 25,
                'medicos' => 10,
                'pacientes' => null,
                'citas_mes' => null,
            ],
        ],
    ],

    'recursos' => [
        'usuarios' => 'usuarios activos',
        'medicos' => 'médicos activos',
        'pacientes' => 'pacientes',
        'citas_mes' => 'citas al mes',
    ],
];
