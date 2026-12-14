@extends('plantilla')
@section('titulo', 'Expediente '.$paciente->numero_expediente)
@section('contenido')
@php($rol = auth()->user()->rol)
<div class="clinica-ficha d-flex flex-wrap gap-3 justify-content-between align-items-center mb-3">
    <div>
        <p class="text-secondary mb-1">{{ $paciente->numero_expediente }}@if($paciente->edad() !== null) · {{ $paciente->edad() }} años @endif</p>
        <h1 class="h3 mb-0">{{ $paciente->nombreCompleto() }}</h1>
    </div>
    @if($rol !== 'medico')
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('citas.create', ['paciente_id' => $paciente->id]) }}" class="btn btn-primary">Agendar cita</a>
            <a href="{{ route('pacientes.edit', $paciente) }}" class="btn btn-outline-primary">Editar datos</a>
        </div>
    @endif
</div>
@if($rol === 'medico' && $paciente->antecedentes?->alergias)
    <div class="alert alert-warning" role="alert"><strong>Alergias:</strong> {{ $paciente->antecedentes->alergias }}</div>
@endif
<div class="card mb-4"><div class="card-body"><h2 class="h5">Datos generales</h2><div class="row g-3">
    <div class="col-md-4"><strong>Fecha de nacimiento:</strong> {{ $paciente->fecha_nacimiento ? \Illuminate\Support\Carbon::parse($paciente->fecha_nacimiento)->format('d/m/Y') : '—' }}</div>
    <div class="col-md-4"><strong>Sexo:</strong> {{ $paciente->sexo ? ucfirst(str_replace('_', ' ', $paciente->sexo)) : '—' }}</div>
    <div class="col-md-4"><strong>Teléfono:</strong> {{ $paciente->telefono ?: '—' }}</div>
    <div class="col-md-4"><strong>Correo:</strong> {{ $paciente->correo ?: '—' }}</div>
    <div class="col-md-4"><strong>Emergencia:</strong> {{ $paciente->contacto_emergencia_nombre ?: '—' }}</div>
    <div class="col-md-4"><strong>Tel. emergencia:</strong> {{ $paciente->contacto_emergencia_telefono ?: '—' }}</div>
</div></div></div>
@if($rol !== 'medico')
<div class="card mb-4"><div class="card-body"><h2 class="h5">Citas recientes</h2><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Fecha</th><th>Médico</th><th>Motivo</th><th>Estado</th></tr></thead><tbody>
@forelse($paciente->citas as $cita)<tr><td>{{ $cita->fecha_hora_inicio->format('d/m/Y H:i') }}</td><td>{{ $cita->medico->nombre }}</td><td>{{ $cita->motivo_breve ?: '—' }}</td><td>@include('estado-cita', ['estado' => $cita->estado])</td></tr>
@empty<tr><td colspan="4">Sin citas registradas.</td></tr>@endforelse
</tbody></table></div></div></div>
@endif
@if($rol === 'medico')
<div class="card mb-4"><div class="card-body"><h2 class="h5">Antecedentes clínicos</h2>
    @if($paciente->antecedentes?->updated_at)
        <p class="small text-secondary">Última actualización: {{ $paciente->antecedentes->updated_at->format('d/m/Y H:i') }}</p>
    @endif
    <form method="post" action="{{ route('pacientes.antecedentes', $paciente) }}">@csrf @method('PUT')
        @foreach(['antecedentes_personales' => 'Antecedentes personales', 'antecedentes_familiares' => 'Antecedentes familiares', 'alergias' => 'Alergias', 'medicamentos_habituales' => 'Medicamentos habituales'] as $campo => $titulo)
            <div class="mb-3"><label for="{{ $campo }}" class="form-label">{{ $titulo }}</label><textarea id="{{ $campo }}" name="{{ $campo }}" rows="2" class="form-control">{{ old($campo, $paciente->antecedentes?->$campo) }}</textarea></div>
        @endforeach
        <button class="btn btn-primary">Guardar antecedentes</button>
    </form>
</div></div>
<div class="card"><div class="card-body"><h2 class="h5">Historial de consultas</h2><div class="table-responsive"><table class="table"><thead><tr><th>Fecha</th><th>Médico</th><th>Diagnóstico</th><th>Signos</th><th></th></tr></thead><tbody>
@forelse($paciente->consultas->sortByDesc('fecha_hora') as $consulta)<tr>
    <td>{{ $consulta->fecha_hora->format('d/m/Y H:i') }}</td><td>{{ $consulta->medico->nombre }}</td><td>{{ \Illuminate\Support\Str::limit($consulta->diagnostico, 80) }}</td>
    <td class="small text-secondary">@if($s = $consulta->signosVitales){{ $s->presion_arterial_sistolica ? $s->presion_arterial_sistolica.'/'.$s->presion_arterial_diastolica.' mmHg' : '' }} {{ $s->peso ? $s->peso.' kg' : '' }}@else — @endif</td>
    <td><div class="d-flex gap-1"><a href="{{ route('consultas.show', $consulta) }}" class="btn btn-outline-primary btn-sm">Ver</a><a href="{{ route('consultas.receta', $consulta) }}" class="btn btn-outline-secondary btn-sm" target="_blank">Receta</a></div></td>
</tr>
@empty<tr><td colspan="5" class="text-secondary">Sin consultas registradas.</td></tr>@endforelse
</tbody></table></div></div></div>
@endif
@endsection
