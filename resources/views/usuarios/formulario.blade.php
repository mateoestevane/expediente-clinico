@extends('plantilla')
@section('titulo', $usuario->exists ? 'Editar usuario' : 'Nuevo usuario')
@section('contenido')
<h1 class="h3 mb-4">{{ $usuario->exists ? 'Editar usuario' : 'Nuevo usuario' }}</h1>
<form method="post" action="{{ $usuario->exists ? route('usuarios.update', $usuario) : route('usuarios.store') }}" class="card">@csrf @if($usuario->exists) @method('PUT') @endif
<div class="card-body"><div class="row g-3">
    <div class="col-md-6"><label for="nombre" class="form-label">Nombre *</label><input id="nombre" name="nombre" class="form-control" value="{{ old('nombre', $usuario->nombre) }}" required></div>
    <div class="col-md-6"><label for="correo" class="form-label">Correo *</label><input id="correo" name="correo" type="email" class="form-control" value="{{ old('correo', $usuario->correo) }}" required></div>
    <div class="col-md-6"><label for="contrasena" class="form-label">Contraseña {{ $usuario->exists ? '(dejar vacía para conservar)' : '*' }}</label><input id="contrasena" name="contrasena" type="password" class="form-control" {{ $usuario->exists ? '' : 'required' }}></div>
    <div class="col-md-3"><label for="rol" class="form-label">Rol *</label><select id="rol" name="rol" class="form-select" required>@foreach(['administrador' => 'Administrador', 'recepcion' => 'Recepción', 'medico' => 'Médico'] as $valor => $etiqueta)<option value="{{ $valor }}" @selected(old('rol', $usuario->rol) === $valor)>{{ $etiqueta }}</option>@endforeach</select></div>
    <div class="col-md-3"><label for="activo" class="form-label">Estado</label><select id="activo" name="activo" class="form-select"><option value="1" @selected(old('activo', $usuario->exists ? (int) $usuario->activo : 1) == 1)>Activo</option><option value="0" @selected(old('activo', $usuario->exists ? (int) $usuario->activo : 1) == 0)>Inactivo</option></select></div>
</div></div>
<div class="card-footer bg-white d-flex gap-2"><button class="btn btn-primary">Guardar</button><a href="{{ route('usuarios.index') }}" class="btn btn-outline-secondary">Cancelar</a></div>
</form>
@endsection
