@extends('plataforma.plantilla')
@section('titulo', 'Clínicas')
@section('contenido')
<h1 class="h3 mb-1">Clínicas registradas</h1>
<p class="text-secondary mb-4">Solo se muestran datos de cuenta. La información de pacientes y expedientes de cada clínica no es visible desde aquí.</p>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3"><div class="card h-100 clinica-indicador"><div class="card-body"><p class="text-secondary mb-1">Clínicas</p><strong class="h3">{{ $totales['clinicas'] }}</strong></div></div></div>
    <div class="col-6 col-md-3"><div class="card h-100 clinica-indicador"><div class="card-body"><p class="text-secondary mb-1">Activas</p><strong class="h3">{{ $totales['activas'] }}</strong></div></div></div>
    <div class="col-6 col-md-3"><div class="card h-100 clinica-indicador"><div class="card-body"><p class="text-secondary mb-1">Nuevas (30 días)</p><strong class="h3">{{ $totales['nuevas30'] }}</strong></div></div></div>
    <div class="col-6 col-md-3"><div class="card h-100 clinica-indicador"><div class="card-body"><p class="text-secondary mb-1">Cuentas de usuario</p><strong class="h3">{{ $totales['cuentas'] }}</strong></div></div></div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-8"><div class="card h-100"><div class="card-body">
        <h2 class="h5 mb-3">Altas por mes</h2>
        @php($maximo = max(1, $meses->max('total')))
        <div class="plataforma-grafica" role="img" aria-label="Clínicas registradas por mes en los últimos seis meses">
            @foreach($meses as $mes)
                <div class="plataforma-columna">
                    <span class="plataforma-valor">{{ $mes['total'] }}</span>
                    <div class="plataforma-barra" style="height: {{ max(2, round($mes['total'] / $maximo * 100)) }}%"></div>
                    <span class="plataforma-mes">{{ $mes['etiqueta'] }}</span>
                </div>
            @endforeach
        </div>
    </div></div></div>
    <div class="col-lg-4"><div class="card h-100"><div class="card-body">
        <h2 class="h5 mb-3">Por plan</h2>
        <ul class="list-unstyled mb-0">
            @foreach($planes as $clave => $plan)
                <li class="d-flex justify-content-between border-bottom py-2"><span>{{ $plan['nombre'] }}</span><strong>{{ $porPlan[$clave] ?? 0 }}</strong></li>
            @endforeach
        </ul>
    </div></div></div>
</div>

<form method="get" action="{{ route('plataforma.panel') }}" class="row g-2 mb-3 align-items-end">
    <div class="col-md-5"><label for="buscar" class="form-label small">Buscar por nombre</label><input id="buscar" name="buscar" class="form-control" value="{{ $filtros['buscar'] ?? '' }}"></div>
    <div class="col-6 col-md-2"><label for="plan" class="form-label small">Plan</label><select id="plan" name="plan" class="form-select"><option value="">Todos</option>@foreach($planes as $clave => $plan)<option value="{{ $clave }}" @selected(($filtros['plan'] ?? null) === $clave)>{{ $plan['nombre'] }}</option>@endforeach</select></div>
    <div class="col-6 col-md-2"><label for="estado" class="form-label small">Estado</label><select id="estado" name="estado" class="form-select"><option value="">Todos</option><option value="activa" @selected(($filtros['estado'] ?? null) === 'activa')>Activa</option><option value="suspendida" @selected(($filtros['estado'] ?? null) === 'suspendida')>Suspendida</option></select></div>
    <div class="col-auto"><button class="btn btn-outline-primary">Filtrar</button></div>
</form>

<div class="card"><div class="table-responsive"><table class="table mb-0"><thead><tr><th>Clínica</th><th>Registro</th><th>Plan</th><th>Cuentas</th><th>Estado</th><th></th></tr></thead><tbody>
@forelse($clinicas as $clinica)<tr>
    <td><strong>{{ $clinica->nombre }}</strong><br><span class="small text-secondary">{{ $clinica->slug }}</span></td>
    <td class="text-nowrap">{{ $clinica->created_at->format('d/m/Y') }}</td>
    <td>{{ $clinica->nombrePlan() }}</td>
    <td class="small">{{ $clinica->usuarios_count }} <span class="text-secondary">({{ $clinica->administradores_count }} adm · {{ $clinica->medicos_count }} méd · {{ $clinica->recepcion_count }} rec)</span></td>
    <td><span class="badge rounded-pill {{ $clinica->activa ? 'bg-success-subtle text-success-emphasis' : 'bg-danger-subtle text-danger-emphasis' }}">{{ $clinica->activa ? 'Activa' : 'Suspendida' }}</span></td>
    <td><a href="{{ route('plataforma.clinicas.show', $clinica) }}" class="btn btn-outline-primary btn-sm">Ver</a></td>
</tr>@empty<tr><td colspan="6">No hay clínicas registradas.</td></tr>@endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $clinicas->links('pagination::bootstrap-5') }}</div>
@endsection
