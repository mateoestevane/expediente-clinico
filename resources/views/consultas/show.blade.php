@extends('plantilla')
@section('titulo', 'Detalle de consulta')
@section('contenido')
<div class="d-flex flex-wrap gap-2 justify-content-between align-items-start mb-4">
    <div>
        <h1 class="h3 mb-1">Consulta del {{ $consulta->fecha_hora->format('d/m/Y H:i') }}</h1>
        <p class="text-secondary mb-0">Paciente: <a href="{{ route('pacientes.show', $consulta->paciente) }}">{{ $consulta->paciente->nombreCompleto() }}</a> · Atendió: {{ $consulta->medico->nombre }}</p>
    </div>
    <a href="{{ route('consultas.receta', $consulta) }}" class="btn btn-primary" target="_blank">Imprimir receta</a>
</div>
<div class="card mb-3"><div class="card-body">
    <h2 class="h5">Nota clínica</h2>
    <p><strong>Motivo:</strong><br>{!! nl2br(e($consulta->motivo_consulta)) !!}</p>
    <p><strong>Síntomas:</strong><br>{!! nl2br(e($consulta->sintomas ?: '—')) !!}</p>
    <p><strong>Diagnóstico:</strong><br>{!! nl2br(e($consulta->diagnostico)) !!}</p>
    <p><strong>Tratamiento:</strong><br>{!! nl2br(e($consulta->tratamiento ?: '—')) !!}</p>
    <p class="mb-0"><strong>Observaciones:</strong><br>{!! nl2br(e($consulta->observaciones ?: '—')) !!}</p>
</div></div>
<div class="card"><div class="card-body"><h2 class="h5">Signos vitales</h2>
@if($s = $consulta->signosVitales)
    <div class="row g-2">
        <div class="col-md-4">Presión: {{ $s->presion_arterial_sistolica ?? '—' }}/{{ $s->presion_arterial_diastolica ?? '—' }} mmHg</div>
        <div class="col-md-4">Temperatura: {{ $s->temperatura ?? '—' }} °C</div>
        <div class="col-md-4">Pulso: {{ $s->pulso ?? '—' }} lpm</div>
        <div class="col-md-4">Peso: {{ $s->peso ?? '—' }} kg</div>
        <div class="col-md-4">Talla: {{ $s->talla ?? '—' }} m</div>
        <div class="col-md-4">IMC: {{ $s->imc() ?? '—' }}</div>
    </div>
@else <p class="text-secondary mb-0">No se registraron signos vitales.</p> @endif
</div></div>
@endsection
