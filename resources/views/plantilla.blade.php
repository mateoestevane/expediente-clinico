<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Inicio') | Expedientes Clínicos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="{{ asset('clinica.css') }}" rel="stylesheet">
</head>
<body>
<header class="clinica-cabecera">
    <div class="container clinica-contenedor clinica-barra py-3">
        <a class="clinica-marca" href="{{ route('inicio') }}">
            <span class="clinica-simbolo" aria-hidden="true">+</span>
            Expedientes Clínicos
        </a>
        @auth
            <nav class="clinica-nav" aria-label="Navegación principal">
                <a class="nav-link" href="{{ route('inicio') }}" @if(request()->routeIs('inicio', 'inicio.*')) aria-current="page" @endif>Inicio</a>
                <a class="nav-link" href="{{ route('pacientes.index') }}" @if(request()->routeIs('pacientes.*')) aria-current="page" @endif>Pacientes</a>
                <a class="nav-link" href="{{ route('citas.index') }}" @if(request()->routeIs('citas.*', 'consultas.*')) aria-current="page" @endif>Citas</a>
                @if(auth()->user()->rol === 'administrador')
                    <a class="nav-link" href="{{ route('usuarios.index') }}" @if(request()->routeIs('usuarios.*')) aria-current="page" @endif>Usuarios</a>
                @endif
            </nav>
            <div class="clinica-cuenta">
                <span class="small text-secondary">{{ auth()->user()->nombre }}</span>
                <form method="post" action="{{ route('salir') }}">
                    @csrf
                    <button class="btn btn-outline-secondary btn-sm">Salir</button>
                </form>
            </div>
        @endauth
    </div>
</header>
<main class="container clinica-contenedor py-4 py-md-5">
    @if(session('mensaje'))
        <div class="alert alert-success" role="status">{{ session('mensaje') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger" role="alert">
            <strong>Revisa los datos:</strong>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @yield('contenido')
</main>
</body>
</html>
