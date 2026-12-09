@extends('plantilla')
@section('titulo', 'Pacientes')
@section('contenido')
<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3"><h1 class="h3 mb-0">Pacientes</h1>@if(auth()->user()->rol !== 'medico')<a href="{{ route('pacientes.create') }}" class="btn btn-primary">Registrar paciente</a>@endif</div>
<form method="get" action="{{ route('pacientes.index') }}" class="row g-2 mb-3">
    <div class="col-md-6"><label for="buscar" class="visually-hidden">Buscar paciente</label><input id="buscar" name="buscar" class="form-control" value="{{ $buscar }}" placeholder="Nombre, apellido o número de expediente"></div>
    <div class="col-auto"><button class="btn btn-outline-primary">Buscar</button></div>
</form>
<div class="card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Expediente</th><th>Nombre</th><th>Teléfono</th><th></th></tr></thead><tbody>
@forelse($pacientes as $paciente)<tr>
    <td>{{ $paciente->numero_expediente }}</td><td>{{ $paciente->nombre }} {{ $paciente->apellido_paterno }} {{ $paciente->apellido_materno }}</td><td>{{ $paciente->telefono ?: '—' }}</td>
    <td><a href="{{ route('pacientes.show', $paciente) }}" class="btn btn-outline-primary btn-sm">Ver</a></td>
</tr>@empty<tr><td colspan="4" class="text-secondary">No se encontraron pacientes.</td></tr>@endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $pacientes->links('pagination::bootstrap-5') }}</div>
@endsection
