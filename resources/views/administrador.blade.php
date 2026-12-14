@extends('plantilla')
@section('titulo', 'Inicio de administrador')
@section('contenido')
<h1 class="h3 mb-1">Resumen de la clínica</h1>
<p class="text-secondary mb-4">Actividad general y administración del personal.</p>
@if($sinPersonal)
    <div class="card mb-4 clinica-bienvenida"><div class="card-body">
        <h2 class="h5">Primeros pasos</h2>
        <ol class="mb-3">
            <li>Completa los <a href="{{ route('clinica.edit') }}">datos de tu clínica</a> (aparecen en las recetas).</li>
            <li>Da de alta a tu <a href="{{ route('usuarios.create') }}">recepción y a tus médicos</a>.</li>
            <li>Registra a tu primer paciente y agenda su cita.</li>
        </ol>
        <a href="{{ route('usuarios.create') }}" class="btn btn-primary btn-sm">Agregar personal</a>
    </div></div>
@endif
<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card h-100 clinica-indicador"><div class="card-body"><p class="text-secondary mb-1">Pacientes registrados</p><strong class="h3">{{ $pacientes }}</strong></div></div></div>
    <div class="col-md-4"><div class="card h-100 clinica-indicador"><div class="card-body"><p class="text-secondary mb-1">Citas de hoy</p><strong class="h3">{{ $citasHoy }}</strong></div></div></div>
    <div class="col-md-4"><div class="card h-100 clinica-indicador"><div class="card-body"><p class="text-secondary mb-1">Usuarios activos</p><strong class="h3">{{ $usuarios }}</strong></div></div></div>
</div>
<div class="row g-3">
    <div class="col-lg-8"><div class="card"><div class="card-body"><h2 class="h5">Citas de hoy</h2>
        <div class="table-responsive"><table class="table table-sm"><thead><tr><th>Hora</th><th>Paciente</th><th>Médico</th><th>Estado</th></tr></thead><tbody>
        @forelse($citas as $cita)<tr><td>{{ $cita->fecha_hora_inicio->format('H:i') }}</td><td>{{ $cita->paciente->nombre }} {{ $cita->paciente->apellido_paterno }}</td><td>{{ $cita->medico->nombre }}</td><td>@include('estado-cita', ['estado' => $cita->estado])</td></tr>
        @empty<tr><td colspan="4" class="text-secondary">No hay citas registradas para hoy.</td></tr>@endforelse
        </tbody></table></div>
    </div></div></div>
    <div class="col-lg-4 d-grid gap-3 align-content-start">
        <div class="card"><div class="card-body">@include('uso-plan', ['clinica' => $clinica, 'recursos' => $recursos])</div></div>
        <div class="card"><div class="card-body"><h2 class="h5">Gestión</h2><div class="d-grid gap-2">
            <a href="{{ route('usuarios.index') }}" class="btn btn-outline-primary">Usuarios</a>
            <a href="{{ route('pacientes.index') }}" class="btn btn-outline-primary">Pacientes</a>
            <a href="{{ route('citas.index') }}" class="btn btn-outline-primary">Agenda general</a>
            <a href="{{ route('bitacora.index') }}" class="btn btn-outline-primary">Bitácora de accesos</a>
        </div></div></div>
    </div>
</div>
@endsection
