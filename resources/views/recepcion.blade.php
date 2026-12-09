@extends('plantilla')
@section('titulo', 'Inicio de recepción')
@section('contenido')
<h1 class="h3 mb-1">Agenda y atención a pacientes</h1>
<p class="text-secondary mb-4">Consulta las citas del día y registra pacientes.</p>
<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card h-100 clinica-indicador"><div class="card-body"><p class="text-secondary mb-1">Programadas</p><strong class="h3">{{ $programadas }}</strong></div></div></div>
    <div class="col-md-4"><div class="card h-100 clinica-indicador"><div class="card-body"><p class="text-secondary mb-1">En atención</p><strong class="h3">{{ $enAtencion }}</strong></div></div></div>
    <div class="col-md-4"><div class="card h-100 clinica-indicador"><div class="card-body"><p class="text-secondary mb-1">Finalizadas</p><strong class="h3">{{ $finalizadas }}</strong></div></div></div>
</div>
<div class="d-flex flex-wrap gap-2 mb-3"><a href="{{ route('pacientes.create') }}" class="btn btn-primary">Registrar paciente</a><a href="{{ route('citas.create') }}" class="btn btn-outline-primary">Programar cita</a></div>
<div class="card"><div class="card-body"><h2 class="h5">Citas de hoy</h2><div class="table-responsive"><table class="table"><thead><tr><th>Hora</th><th>Paciente</th><th>Médico</th><th>Estado</th></tr></thead><tbody>
@forelse($citas as $cita)<tr><td>{{ $cita->fecha_hora_inicio->format('H:i') }}</td><td>{{ $cita->paciente->nombre }} {{ $cita->paciente->apellido_paterno }}</td><td>{{ $cita->medico->nombre }}</td><td>@include('estado-cita', ['estado' => $cita->estado])</td></tr>
@empty<tr><td colspan="4" class="text-secondary">No hay citas registradas para hoy.</td></tr>@endforelse
</tbody></table></div></div></div>
@endsection
