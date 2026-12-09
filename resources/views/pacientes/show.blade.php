@extends('plantilla')
@section('titulo', 'Expediente '.$paciente->numero_expediente)
@section('contenido')
<div class="clinica-ficha d-flex flex-wrap gap-3 justify-content-between align-items-center mb-3"><div><p class="text-secondary mb-1">{{ $paciente->numero_expediente }}</p><h1 class="h3 mb-0">{{ $paciente->nombre }} {{ $paciente->apellido_paterno }} {{ $paciente->apellido_materno }}</h1></div>@if(auth()->user()->rol !== 'medico')<a href="{{ route('pacientes.edit', $paciente) }}" class="btn btn-outline-primary">Editar datos</a>@endif</div>
<div class="card mb-4"><div class="card-body"><h2 class="h5">Datos generales</h2><div class="row g-3">
    <div class="col-md-4"><strong>Fecha de nacimiento:</strong> {{ $paciente->fecha_nacimiento }}</div>
    <div class="col-md-4"><strong>Sexo:</strong> {{ $paciente->sexo ?: '—' }}</div>
    <div class="col-md-4"><strong>Teléfono:</strong> {{ $paciente->telefono ?: '—' }}</div>
    <div class="col-md-4"><strong>Correo:</strong> {{ $paciente->correo ?: '—' }}</div>
    <div class="col-md-4"><strong>Emergencia:</strong> {{ $paciente->contacto_emergencia_nombre ?: '—' }}</div>
    <div class="col-md-4"><strong>Tel. emergencia:</strong> {{ $paciente->contacto_emergencia_telefono ?: '—' }}</div>
</div></div></div>
@if(auth()->user()->rol === 'medico')
<div class="card mb-4"><div class="card-body"><h2 class="h5">Antecedentes clínicos</h2>
    <form method="post" action="{{ route('pacientes.antecedentes', $paciente) }}">@csrf @method('PUT')
        @foreach(['antecedentes_personales' => 'Antecedentes personales', 'antecedentes_familiares' => 'Antecedentes familiares', 'alergias' => 'Alergias', 'medicamentos_habituales' => 'Medicamentos habituales'] as $campo => $titulo)
            <div class="mb-3"><label for="{{ $campo }}" class="form-label">{{ $titulo }}</label><textarea id="{{ $campo }}" name="{{ $campo }}" rows="2" class="form-control">{{ old($campo, $paciente->antecedentes?->$campo) }}</textarea></div>
        @endforeach
        <button class="btn btn-primary">Guardar antecedentes</button>
    </form>
</div></div>
<div class="card"><div class="card-body"><h2 class="h5">Historial de consultas</h2><div class="table-responsive"><table class="table"><thead><tr><th>Fecha</th><th>Médico</th><th>Diagnóstico</th><th></th></tr></thead><tbody>
@forelse($paciente->consultas->sortByDesc('fecha_hora') as $consulta)<tr><td>{{ $consulta->fecha_hora->format('d/m/Y H:i') }}</td><td>{{ $consulta->medico->nombre }}</td><td>{{ $consulta->diagnostico }}</td><td><a href="{{ route('consultas.show', $consulta) }}" class="btn btn-outline-primary btn-sm">Ver</a></td></tr>
@empty<tr><td colspan="4" class="text-secondary">Sin consultas registradas.</td></tr>@endforelse
</tbody></table></div></div></div>
@endif
@endsection
