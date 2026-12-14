@extends('plantilla')
@section('titulo', 'Registrar consulta')
@section('contenido')
<h1 class="h3 mb-1">Registrar consulta</h1>
<p class="text-secondary mb-4">Paciente: {{ $cita->paciente->nombre }} {{ $cita->paciente->apellido_paterno }} · {{ $cita->fecha_hora_inicio->format('d/m/Y H:i') }}</p>
@if($cita->paciente->antecedentes?->alergias)
<div class="alert alert-warning" role="alert"><strong>Alergias:</strong> {{ $cita->paciente->antecedentes->alergias }}</div>
@endif
<form method="post" action="{{ route('consultas.store', $cita) }}" class="card">@csrf
<div class="card-body">
    <h2 class="h5">Nota clínica</h2>
    <div class="mb-3"><label for="motivo_consulta" class="form-label">Motivo de consulta *</label><textarea id="motivo_consulta" name="motivo_consulta" class="form-control" rows="2" required>{{ old('motivo_consulta', $cita->motivo_breve) }}</textarea></div>
    <div class="mb-3"><label for="sintomas" class="form-label">Síntomas</label><textarea id="sintomas" name="sintomas" class="form-control" rows="2">{{ old('sintomas') }}</textarea></div>
    <div class="mb-3"><label for="diagnostico" class="form-label">Diagnóstico *</label><textarea id="diagnostico" name="diagnostico" class="form-control" rows="2" required>{{ old('diagnostico') }}</textarea></div>
    <div class="mb-3"><label for="tratamiento" class="form-label">Tratamiento e indicaciones <span class="text-secondary fw-normal small">(aparece en la receta)</span></label><textarea id="tratamiento" name="tratamiento" class="form-control" rows="4">{{ old('tratamiento') }}</textarea></div>
    <div class="mb-4"><label for="observaciones" class="form-label">Observaciones</label><textarea id="observaciones" name="observaciones" class="form-control" rows="2">{{ old('observaciones') }}</textarea></div>
    <h2 class="h5">Signos vitales</h2>
    <div class="row g-3">
        <div class="col-md-4"><label for="presion_arterial_sistolica" class="form-label">Presión sistólica (mmHg)</label><input id="presion_arterial_sistolica" name="presion_arterial_sistolica" type="number" class="form-control" value="{{ old('presion_arterial_sistolica') }}"></div>
        <div class="col-md-4"><label for="presion_arterial_diastolica" class="form-label">Presión diastólica (mmHg)</label><input id="presion_arterial_diastolica" name="presion_arterial_diastolica" type="number" class="form-control" value="{{ old('presion_arterial_diastolica') }}"></div>
        <div class="col-md-4"><label for="temperatura" class="form-label">Temperatura (°C)</label><input id="temperatura" name="temperatura" type="number" step="0.1" class="form-control" value="{{ old('temperatura') }}"></div>
        <div class="col-md-4"><label for="pulso" class="form-label">Pulso (lpm)</label><input id="pulso" name="pulso" type="number" class="form-control" value="{{ old('pulso') }}"></div>
        <div class="col-md-4"><label for="peso" class="form-label">Peso (kg)</label><input id="peso" name="peso" type="number" step="0.01" class="form-control" value="{{ old('peso') }}"></div>
        <div class="col-md-4"><label for="talla" class="form-label">Talla (m)</label><input id="talla" name="talla" type="number" step="0.01" class="form-control" value="{{ old('talla') }}"></div>
    </div>
</div>
<div class="card-footer bg-white d-flex gap-2"><button class="btn btn-primary">Finalizar consulta</button><a href="{{ route('citas.index') }}" class="btn btn-outline-secondary">Volver</a></div>
</form>
@endsection
