<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Datos de la clínica y consumo de su plan, para su administrador. */
class ClinicaController extends Controller
{
    public function edit(Request $request): View
    {
        return view('clinica.configuracion', [
            'clinica' => $request->user()->clinica,
            'recursos' => config('planes.recursos'),
            'planes' => config('planes.planes'),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:150'],
            'telefono' => ['nullable', 'string', 'max:30'],
            'correo_contacto' => ['nullable', 'email', 'max:255'],
            'direccion' => ['nullable', 'string', 'max:255'],
        ]);
        $request->user()->clinica->update($datos);

        return back()->with('mensaje', 'Datos de la clínica actualizados.');
    }
}
