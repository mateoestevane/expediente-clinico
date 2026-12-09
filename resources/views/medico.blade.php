@extends('plantilla')
@section('titulo', 'Inicio de médico')
@section('contenido')
<h1 class="h3 mb-1">Mi jornada</h1>
<p class="text-secondary mb-4">Citas asignadas y atención clínica.</p>
<div class="row g-3 mb-4">
    <div class="col-md-4"><div class="card h-100 clinica-indicador"><div class="card-body"><p class="text-secondary mb-1">Mis citas de hoy</p><strong class="h3">{{ $citas->count() }}</strong></div></div></div>
    <div class="col-md-4"><div class="card h-100 clinica-indicador"><div class="card-body"><p class="text-secondary mb-1">Pendientes</p><strong class="h3">{{ $pendientes }}</strong></div></div></div>
    <div class="col-md-4"><div class="card h-100 clinica-indicador"><div class="card-body"><p class="text-secondary mb-1">Finalizadas</p><strong class="h3">{{ $finalizadas }}</strong></div></div></div>
</div>
<div class="card"><div class="card-body"><h2 class="h5">Mi agenda de hoy</h2><div class="table-responsive"><table class="table"><thead><tr><th>Hora</th><th>Paciente</th><th>Estado</th><th></th></tr></thead><tbody>
@forelse($citas as $cita)<tr><td>{{ $cita->fecha_hora_inicio->format('H:i') }}</td><td>{{ $cita->paciente->nombre }} {{ $cita->paciente->apellido_paterno }}</td><td>@include('estado-cita', ['estado' => $cita->estado])</td><td><div class="d-flex flex-wrap gap-1"><a href="{{ route('pacientes.show', $cita->paciente) }}" class="btn btn-outline-primary btn-sm">Expediente</a> @if($cita->estado === 'programada')<form method="post" action="{{ route('citas.iniciar', $cita) }}">@csrf @method('PATCH')<button class="btn btn-primary btn-sm">Iniciar atención</button></form>@elseif($cita->estado === 'en_atencion')<a href="{{ route('consultas.create', $cita) }}" class="btn btn-primary btn-sm">Continuar</a>@endif</div></td></tr>
@empty<tr><td colspan="4" class="text-secondary">No tienes citas registradas para hoy.</td></tr>@endforelse
</tbody></table></div></div></div>
@endsection
