@extends('plantilla')
@section('titulo', 'Programar cita')
@section('contenido')
<h1 class="h3 mb-4">Programar cita</h1>
<form method="post" action="{{ route('citas.store') }}" class="card">@csrf
    <div class="card-body"><div class="row g-3">
        <div class="col-md-6"><label for="paciente_id" class="form-label">Paciente *</label><select id="paciente_id" name="paciente_id" class="form-select" required><option value="">Seleccionar</option>@foreach($pacientes as $paciente)<option value="{{ $paciente->id }}" @selected(old('paciente_id', $pacienteSeleccionado) == $paciente->id)>{{ $paciente->numero_expediente }} · {{ $paciente->nombre }} {{ $paciente->apellido_paterno }}</option>@endforeach</select></div>
        <div class="col-md-6"><label for="medico_id" class="form-label">Médico *</label><select id="medico_id" name="medico_id" class="form-select" required><option value="">Seleccionar</option>@foreach($medicos as $medico)<option value="{{ $medico->id }}" @selected(old('medico_id') == $medico->id)>{{ $medico->nombre }}</option>@endforeach</select></div>
        <div class="col-md-6"><label for="fecha_hora_inicio" class="form-label">Inicio *</label><input id="fecha_hora_inicio" name="fecha_hora_inicio" type="datetime-local" class="form-control" value="{{ old('fecha_hora_inicio') }}" required></div>
        <div class="col-md-6"><label for="fecha_hora_fin" class="form-label">Fin *</label><input id="fecha_hora_fin" name="fecha_hora_fin" type="datetime-local" class="form-control" value="{{ old('fecha_hora_fin') }}" required></div>
        <div class="col-12"><label for="motivo_breve" class="form-label">Motivo breve</label><input id="motivo_breve" name="motivo_breve" class="form-control" value="{{ old('motivo_breve') }}"></div>
    </div></div>
    <div class="card-footer bg-white d-flex gap-2"><button class="btn btn-primary">Guardar cita</button><a href="{{ route('citas.index') }}" class="btn btn-outline-secondary">Cancelar</a></div>
</form>
@endsection
