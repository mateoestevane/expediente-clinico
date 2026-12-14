@extends('plantilla')
@section('titulo', 'Usuarios')
@section('contenido')
<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
    <div><h1 class="h3 mb-0">Usuarios</h1><p class="small text-secondary mb-0">Plan {{ $clinica->nombrePlan() }}: {{ $clinica->uso('usuarios') }} de {{ $clinica->limite('usuarios') ?? '∞' }} cuentas activas · {{ $clinica->uso('medicos') }} de {{ $clinica->limite('medicos') ?? '∞' }} médicos</p></div>
    <a href="{{ route('usuarios.create') }}" class="btn btn-primary">Nuevo usuario</a>
</div>
<div class="card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Nombre</th><th>Correo</th><th>Rol</th><th>Estado</th><th></th></tr></thead><tbody>
@forelse($usuarios as $usuario)<tr><td>{{ $usuario->nombre }}@if($usuario->especialidad)<br><span class="small text-secondary">{{ $usuario->especialidad }}</span>@endif</td><td>{{ $usuario->correo }}</td><td>{{ \App\Models\User::ROLES[$usuario->rol] ?? $usuario->rol }}</td><td><span class="badge rounded-pill {{ $usuario->activo ? 'bg-success-subtle text-success-emphasis' : 'bg-secondary-subtle text-secondary-emphasis' }}">{{ $usuario->activo ? 'Activo' : 'Inactivo' }}</span></td><td><a href="{{ route('usuarios.edit', $usuario) }}" class="btn btn-outline-primary btn-sm">Editar</a></td></tr>
@empty<tr><td colspan="5">No hay usuarios.</td></tr>@endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $usuarios->links('pagination::bootstrap-5') }}</div>
@endsection
