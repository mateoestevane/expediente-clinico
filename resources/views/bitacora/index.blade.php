@extends('plantilla')
@section('titulo', 'Bitácora')
@section('contenido')
<h1 class="h3 mb-1">Bitácora de accesos</h1>
<p class="text-secondary mb-4">Quién consultó o modificó información de pacientes y personal.</p>
<form method="get" action="{{ route('bitacora.index') }}" class="row g-2 mb-3 align-items-end">
    <div class="col-sm-5 col-md-4"><label for="usuario_id" class="form-label small">Usuario</label><select id="usuario_id" name="usuario_id" class="form-select"><option value="">Todos</option>@foreach($usuarios as $usuario)<option value="{{ $usuario->id }}" @selected(($filtros['usuario_id'] ?? null) == $usuario->id)>{{ $usuario->nombre }}</option>@endforeach</select></div>
    <div class="col-sm-5 col-md-4"><label for="accion" class="form-label small">Acción</label><select id="accion" name="accion" class="form-select"><option value="">Todas</option>@foreach(\App\Models\Bitacora::ACCIONES as $valor => $etiqueta)<option value="{{ $valor }}" @selected(($filtros['accion'] ?? null) === $valor)>{{ $etiqueta }}</option>@endforeach</select></div>
    <div class="col-auto"><button class="btn btn-outline-primary">Filtrar</button></div>
</form>
<div class="card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Fecha</th><th>Usuario</th><th>Acción</th><th>Paciente</th><th>Detalle</th><th>IP</th></tr></thead><tbody>
@forelse($registros as $registro)<tr>
    <td class="text-nowrap">{{ $registro->created_at->format('d/m/Y H:i') }}</td>
    <td>{{ $registro->usuario?->nombre ?? '—' }}</td>
    <td>{{ $registro->etiqueta() }}</td>
    <td>@if($registro->paciente)<a href="{{ route('pacientes.show', $registro->paciente) }}">{{ $registro->paciente->numero_expediente }}</a> {{ $registro->paciente->nombre }} {{ $registro->paciente->apellido_paterno }}@else — @endif</td>
    <td class="small">{{ $registro->descripcion ?: '—' }}</td>
    <td class="small text-secondary">{{ $registro->ip }}</td>
</tr>@empty<tr><td colspan="6">Aún no hay registros.</td></tr>@endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $registros->links('pagination::bootstrap-5') }}</div>
@endsection
