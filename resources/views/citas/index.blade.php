@extends('plantilla')
@section('titulo', 'Citas')
@section('contenido')
<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3"><h1 class="h3 mb-0">{{ auth()->user()->rol === 'medico' ? 'Mis citas' : 'Citas' }}</h1>@if(auth()->user()->rol !== 'medico')<a href="{{ route('citas.create') }}" class="btn btn-primary">Programar cita</a>@endif</div>
<div class="card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Fecha y hora</th><th>Paciente</th><th>Médico</th><th>Estado</th><th>Acciones</th></tr></thead><tbody>
@forelse($citas as $cita)<tr>
    <td>{{ $cita->fecha_hora_inicio->format('d/m/Y H:i') }}</td><td>{{ $cita->paciente->nombre }} {{ $cita->paciente->apellido_paterno }}</td><td>{{ $cita->medico->nombre }}</td><td>@include('estado-cita', ['estado' => $cita->estado])</td>
    <td class="d-flex flex-wrap gap-1">
        <a href="{{ route('pacientes.show', $cita->paciente) }}" class="btn btn-outline-primary btn-sm">Paciente</a>
        @if(auth()->user()->rol === 'medico' && $cita->estado === 'programada')
            <form method="post" action="{{ route('citas.iniciar', $cita) }}">@csrf @method('PATCH')<button class="btn btn-primary btn-sm">Iniciar atención</button></form>
        @elseif(auth()->user()->rol === 'medico' && $cita->estado === 'en_atencion')
            <a href="{{ route('consultas.create', $cita) }}" class="btn btn-primary btn-sm">Continuar</a>
        @elseif(auth()->user()->rol !== 'medico' && $cita->estado === 'programada')
            <form method="post" action="{{ route('citas.cancelar', $cita) }}">@csrf @method('PATCH')<button class="btn btn-outline-danger btn-sm">Cancelar</button></form>
        @endif
    </td>
</tr>@empty<tr><td colspan="5" class="text-secondary">No hay citas registradas.</td></tr>@endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $citas->links('pagination::bootstrap-5') }}</div>
@endsection
