@extends('plantilla')
@section('titulo', 'Expediente clínico para tu clínica')
@section('contenido')
<section class="portada-heroe">
    <div class="row g-4 align-items-center">
        <div class="col-lg-7">
            <p class="portada-etiqueta">Expediente clínico en línea</p>
            <h1 class="portada-titulo">Pacientes, agenda y expedientes de tu clínica en un solo lugar.</h1>
            <p class="lead text-secondary mb-4">Registra tu clínica en un minuto, da de alta a tu recepción y a tus médicos, y empieza a agendar citas y llevar el historial clínico de cada paciente.</p>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('registro') }}" class="btn btn-primary btn-lg">Registrar mi clínica gratis</a>
                <a href="{{ route('login') }}" class="btn btn-outline-secondary btn-lg">Ya tengo cuenta</a>
            </div>
            <p class="small text-secondary mt-3 mb-0">Sin tarjeta de crédito. Cada clínica ve únicamente su propia información.</p>
        </div>
        <div class="col-lg-5">
            <div class="card portada-muestra"><div class="card-body">
                <p class="small text-secondary mb-2">Así se ve la agenda del día</p>
                <ul class="list-unstyled mb-0">
                    <li class="portada-cita"><span>09:00</span> Revisión general <span class="badge rounded-pill bg-success-subtle text-success-emphasis">Finalizada</span></li>
                    <li class="portada-cita"><span>10:30</span> Control de presión <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis">En atención</span></li>
                    <li class="portada-cita"><span>12:00</span> Primera consulta <span class="badge rounded-pill bg-primary-subtle text-primary-emphasis">Programada</span></li>
                </ul>
            </div></div>
        </div>
    </div>
</section>

<section class="mb-5" aria-labelledby="funciones">
    <h2 id="funciones" class="h4 fw-bold mb-3">Todo lo que necesita una clínica pequeña</h2>
    <div class="row g-3">
        @foreach([
            ['Recepción', 'Registra pacientes con folio automático y agenda citas sin que se encimen los horarios de cada médico.'],
            ['Médicos', 'Agenda del día, expediente con antecedentes y alergias, nota clínica con signos vitales y receta lista para imprimir.'],
            ['Administración', 'Alta de personal por rol, datos de la clínica y bitácora de quién consultó cada expediente.'],
            ['Privacidad', 'Cada clínica tiene su espacio aislado. Recepción no ve notas médicas y todo acceso a expedientes queda registrado.'],
        ] as [$titulo, $texto])
            <div class="col-md-6 col-lg-3"><div class="card h-100"><div class="card-body">
                <h3 class="h6 fw-bold">{{ $titulo }}</h3>
                <p class="small text-secondary mb-0">{{ $texto }}</p>
            </div></div></div>
        @endforeach
    </div>
</section>

<section aria-labelledby="planes">
    <h2 id="planes" class="h4 fw-bold mb-3">Planes</h2>
    <div class="row g-3">
        @foreach($planes as $clave => $plan)
            <div class="col-md-6"><div class="card h-100 {{ $clave === config('planes.predeterminado') ? 'portada-plan-destacado' : '' }}"><div class="card-body">
                <h3 class="h5 fw-bold mb-1">{{ $plan['nombre'] }}</h3>
                <p class="h3 mb-3">{{ $plan['precio'] ? '$'.number_format($plan['precio']).' MXN/mes' : 'Gratis' }}</p>
                <ul class="mb-3">
                    @foreach($recursos as $recurso => $descripcion)
                        <li>{{ $plan['limites'][$recurso] === null ? 'Sin límite de' : 'Hasta '.$plan['limites'][$recurso] }} {{ $descripcion }}</li>
                    @endforeach
                </ul>
                @if($plan['precio'])
                    <span class="badge text-bg-light border text-secondary">Próximamente</span>
                @else
                    <a href="{{ route('registro') }}" class="btn btn-primary">Empezar gratis</a>
                @endif
            </div></div></div>
        @endforeach
    </div>
</section>
@endsection
