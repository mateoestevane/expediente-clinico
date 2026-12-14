@extends('plantilla')
@section('titulo', 'Citas')
@section('contenido')
@php($esMedico = auth()->user()->rol === 'medico')
<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3"><h1 class="h3 mb-0">{{ $esMedico ? 'Mis citas' : 'Citas' }}</h1>@unless($esMedico)<a href="{{ route('citas.create') }}" class="btn btn-primary">Programar cita</a>@endunless</div>
<form method="get" action="{{ route('citas.index') }}" class="card mb-3"><div class="card-body"><div class="row g-2 align-items-end">
    <div class="col-sm-6 col-md-3"><label for="fecha" class="form-label small">Fecha</label><input id="fecha" name="fecha" type="date" class="form-control" value="{{ $filtros['fecha'] ?? '' }}"></div>
    @unless($esMedico)
        <div class="col-sm-6 col-md-3"><label for="medico_id" class="form-label small">Médico</label><select id="medico_id" name="medico_id" class="form-select"><option value="">Todos</option>@foreach($medicos as $medico)<option value="{{ $medico->id }}" @selected(($filtros['medico_id'] ?? null) == $medico->id)>{{ $medico->nombre }}</option>@endforeach</select></div>
    @endunless
    <div class="col-sm-6 col-md-3"><label for="estado" class="form-label small">Estado</label><select id="estado" name="estado" class="form-select"><option value="">Todos</option>@foreach($estados as $estado)<option value="{{ $estado }}" @selected(($filtros['estado'] ?? null) === $estado)>{{ ucfirst(str_replace('_', ' ', $estado === 'en_atencion' ? 'en atención' : ($estado === 'no_asistio' ? 'no asistió' : $estado))) }}</option>@endforeach</select></div>
    <div class="col-sm-6 col-md-3 d-flex gap-2"><button class="btn btn-outline-primary">Filtrar</button><a href="{{ route('citas.index', ['fecha' => today()->toDateString()]) }}" class="btn btn-outline-secondary">Hoy</a>@if(array_filter($filtros))<a href="{{ route('citas.index') }}" class="btn btn-link">Quitar</a>@endif</div>
</div></div></form>
<div class="card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Fecha y hora</th><th>Paciente</th><th>Médico</th><th>Motivo</th><th>Estado</th><th>Acciones</th></tr></thead><tbody>
@forelse($citas as $cita)<tr>
    <td>{{ $cita->fecha_hora_inicio->format('d/m/Y H:i') }}</td><td>{{ $cita->paciente->nombre }} {{ $cita->paciente->apellido_paterno }}</td><td>{{ $cita->medico->nombre }}</td><td class="small">{{ $cita->motivo_breve ?: '—' }}</td><td>@include('estado-cita', ['estado' => $cita->estado])</td>
    <td><div class="d-flex flex-wrap gap-1">
        <a href="{{ route('pacientes.show', $cita->paciente) }}" class="btn btn-outline-primary btn-sm">Paciente</a>
        @if($esMedico && $cita->estado === 'programada')
            <form method="post" action="{{ route('citas.iniciar', $cita) }}">@csrf @method('PATCH')<button class="btn btn-primary btn-sm">Iniciar atención</button></form>
        @elseif($esMedico && $cita->estado === 'en_atencion')
            <a href="{{ route('consultas.create', $cita) }}" class="btn btn-primary btn-sm">Continuar</a>
        @elseif(! $esMedico && $cita->estado === 'programada')
            <form method="post" action="{{ route('citas.cancelar', $cita) }}" onsubmit="return confirm('¿Cancelar esta cita?')">@csrf @method('PATCH')<button class="btn btn-outline-danger btn-sm">Cancelar</button></form>
            @if($cita->fecha_hora_inicio->isPast())
                <form method="post" action="{{ route('citas.no_asistio', $cita) }}">@csrf @method('PATCH')<button class="btn btn-outline-secondary btn-sm">No asistió</button></form>
            @endif
        @endif
    </div></td>
</tr>@empty<tr><td colspan="6" class="text-secondary">No hay citas con esos filtros.</td></tr>@endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $citas->links('pagination::bootstrap-5') }}</div>
@endsection
