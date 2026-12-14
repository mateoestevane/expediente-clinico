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
        <a class="clinica-marca" href="{{ auth('web')->check() ? route('inicio') : route('portada') }}">
            <span class="clinica-simbolo" aria-hidden="true">+</span>
            <span>
                Expedientes Clínicos
                @auth('web')<small class="clinica-nombre-clinica">{{ auth('web')->user()->clinica?->nombre }}</small>@endauth
            </span>
        </a>
        @auth('web')
            @php($rol = auth('web')->user()->rol)
            <nav class="clinica-nav" aria-label="Navegación principal">
                <a class="nav-link" href="{{ route('inicio') }}" @if(request()->routeIs('inicio', 'inicio.*')) aria-current="page" @endif>Inicio</a>
                <a class="nav-link" href="{{ route('pacientes.index') }}" @if(request()->routeIs('pacientes.*')) aria-current="page" @endif>Pacientes</a>
                <a class="nav-link" href="{{ route('citas.index') }}" @if(request()->routeIs('citas.*', 'consultas.*')) aria-current="page" @endif>Citas</a>
                @if($rol === 'administrador')
                    <a class="nav-link" href="{{ route('usuarios.index') }}" @if(request()->routeIs('usuarios.*')) aria-current="page" @endif>Usuarios</a>
                    <a class="nav-link" href="{{ route('bitacora.index') }}" @if(request()->routeIs('bitacora.*')) aria-current="page" @endif>Bitácora</a>
                    <a class="nav-link" href="{{ route('clinica.edit') }}" @if(request()->routeIs('clinica.*')) aria-current="page" @endif>Mi clínica</a>
                @endif
            </nav>
            <div class="clinica-cuenta">
                <span class="small text-secondary">{{ auth('web')->user()->nombre }} · {{ \App\Models\User::ROLES[$rol] ?? $rol }}</span>
                <form method="post" action="{{ route('salir') }}">
                    @csrf
                    <button class="btn btn-outline-secondary btn-sm">Salir</button>
                </form>
            </div>
        @else
            <div class="clinica-cuenta">
                <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-sm">Iniciar sesión</a>
                <a href="{{ route('registro') }}" class="btn btn-primary btn-sm">Registrar mi clínica</a>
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
