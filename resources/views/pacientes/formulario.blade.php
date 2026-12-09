@extends('plantilla')
@section('titulo', $paciente->exists ? 'Editar paciente' : 'Registrar paciente')
@section('contenido')
<h1 class="h3 mb-4">{{ $paciente->exists ? 'Editar paciente' : 'Registrar paciente' }}</h1>
<form method="post" action="{{ $paciente->exists ? route('pacientes.update', $paciente) : route('pacientes.store') }}" class="card">
    @csrf @if($paciente->exists) @method('PUT') @endif
    <div class="card-body"><div class="row g-3">
        <div class="col-md-4"><label for="nombre" class="form-label">Nombre *</label><input id="nombre" name="nombre" class="form-control" value="{{ old('nombre', $paciente->nombre) }}" required></div>
        <div class="col-md-4"><label for="apellido_paterno" class="form-label">Apellido paterno *</label><input id="apellido_paterno" name="apellido_paterno" class="form-control" value="{{ old('apellido_paterno', $paciente->apellido_paterno) }}" required></div>
        <div class="col-md-4"><label for="apellido_materno" class="form-label">Apellido materno</label><input id="apellido_materno" name="apellido_materno" class="form-control" value="{{ old('apellido_materno', $paciente->apellido_materno) }}"></div>
        <div class="col-md-4"><label for="fecha_nacimiento" class="form-label">Fecha de nacimiento *</label><input id="fecha_nacimiento" name="fecha_nacimiento" type="date" class="form-control" value="{{ old('fecha_nacimiento', $paciente->fecha_nacimiento) }}" required></div>
        <div class="col-md-4"><label for="sexo" class="form-label">Sexo</label><select id="sexo" name="sexo" class="form-select"><option value="">Seleccionar</option>@foreach(['femenino' => 'Femenino', 'masculino' => 'Masculino', 'otro' => 'Otro', 'no_especificado' => 'No especificado'] as $valor => $etiqueta)<option value="{{ $valor }}" @selected(old('sexo', $paciente->sexo) === $valor)>{{ $etiqueta }}</option>@endforeach</select></div>
        <div class="col-md-4"><label for="telefono" class="form-label">Teléfono</label><input id="telefono" name="telefono" class="form-control" value="{{ old('telefono', $paciente->telefono) }}"></div>
        <div class="col-md-6"><label for="correo" class="form-label">Correo</label><input id="correo" name="correo" type="email" class="form-control" value="{{ old('correo', $paciente->correo) }}"></div>
        <div class="col-md-6"><label for="contacto_emergencia_nombre" class="form-label">Contacto de emergencia</label><input id="contacto_emergencia_nombre" name="contacto_emergencia_nombre" class="form-control" value="{{ old('contacto_emergencia_nombre', $paciente->contacto_emergencia_nombre) }}"></div>
        <div class="col-md-6"><label for="contacto_emergencia_telefono" class="form-label">Teléfono de emergencia</label><input id="contacto_emergencia_telefono" name="contacto_emergencia_telefono" class="form-control" value="{{ old('contacto_emergencia_telefono', $paciente->contacto_emergencia_telefono) }}"></div>
    </div></div>
    <div class="card-footer bg-white d-flex gap-2"><button class="btn btn-primary">Guardar</button><a href="{{ route('pacientes.index') }}" class="btn btn-outline-secondary">Cancelar</a></div>
</form>
@endsection
