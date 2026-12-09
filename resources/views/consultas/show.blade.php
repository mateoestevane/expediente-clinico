@extends('plantilla')
@section('titulo', 'Detalle de consulta')
@section('contenido')
<h1 class="h3 mb-1">Consulta del {{ $consulta->fecha_hora->format('d/m/Y H:i') }}</h1>
<p class="text-secondary mb-4">Paciente: <a href="{{ route('pacientes.show', $consulta->paciente) }}">{{ $consulta->paciente->nombre }} {{ $consulta->paciente->apellido_paterno }}</a></p>
<div class="card mb-3"><div class="card-body">
    <h2 class="h5">Nota clínica</h2>
    <p><strong>Motivo:</strong><br>{{ $consulta->motivo_consulta }}</p>
    <p><strong>Síntomas:</strong><br>{{ $consulta->sintomas ?: '—' }}</p>
    <p><strong>Diagnóstico:</strong><br>{{ $consulta->diagnostico }}</p>
    <p><strong>Tratamiento:</strong><br>{{ $consulta->tratamiento ?: '—' }}</p>
    <p class="mb-0"><strong>Observaciones:</strong><br>{{ $consulta->observaciones ?: '—' }}</p>
</div></div>
<div class="card"><div class="card-body"><h2 class="h5">Signos vitales</h2>
@if($consulta->signosVitales)
    <div class="row g-2"><div class="col-md-4">Presión: {{ $consulta->signosVitales->presion_arterial_sistolica ?? '—' }}/{{ $consulta->signosVitales->presion_arterial_diastolica ?? '—' }} mmHg</div><div class="col-md-4">Temperatura: {{ $consulta->signosVitales->temperatura ?? '—' }} °C</div><div class="col-md-4">Pulso: {{ $consulta->signosVitales->pulso ?? '—' }} lpm</div><div class="col-md-4">Peso: {{ $consulta->signosVitales->peso ?? '—' }} kg</div><div class="col-md-4">Talla: {{ $consulta->signosVitales->talla ?? '—' }} m</div></div>
@else <p class="text-secondary mb-0">No se registraron signos vitales.</p> @endif
</div></div>
@endsection
