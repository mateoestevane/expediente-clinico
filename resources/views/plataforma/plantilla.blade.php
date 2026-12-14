<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('titulo', 'Panel') | Plataforma</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="{{ asset('clinica.css') }}" rel="stylesheet">
</head>
<body class="plataforma">
<header class="clinica-cabecera plataforma-cabecera">
    <div class="container clinica-contenedor clinica-barra py-3">
        <a class="clinica-marca" href="{{ route('plataforma.panel') }}">
            <span class="clinica-simbolo" aria-hidden="true">+</span>
            <span>Expedientes Clínicos <small class="clinica-nombre-clinica">Panel de la plataforma</small></span>
        </a>
        @auth('plataforma')
            <div class="clinica-cuenta">
                <span class="small text-secondary">{{ auth('plataforma')->user()->nombre }}</span>
                <form method="post" action="{{ route('plataforma.salir') }}">@csrf<button class="btn btn-outline-secondary btn-sm">Salir</button></form>
            </div>
        @endauth
    </div>
</header>
<main class="container clinica-contenedor py-4 py-md-5">
    @if(session('mensaje'))<div class="alert alert-success" role="status">{{ session('mensaje') }}</div>@endif
    @if($errors->any())
        <div class="alert alert-danger" role="alert"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif
    @yield('contenido')
</main>
</body>
</html>
