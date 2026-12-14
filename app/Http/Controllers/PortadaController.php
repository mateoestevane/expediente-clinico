<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PortadaController extends Controller
{
    public function __invoke(Request $request): View|RedirectResponse
    {
        if ($request->user('web')) {
            return redirect()->route('inicio');
        }

        return view('portada', ['planes' => config('planes.planes'), 'recursos' => config('planes.recursos')]);
    }
}
