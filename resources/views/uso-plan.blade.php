{{-- Barras con el consumo del plan de la clínica. Recibe $clinica y $recursos. --}}
<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-3">
    <h2 class="h5 mb-0 text-nowrap">Plan {{ $clinica->nombrePlan() }}</h2>
    @if($clinica->plan === config('planes.predeterminado'))
        <span class="badge text-bg-light border text-secondary">Plan Profesional próximamente</span>
    @endif
</div>
@foreach($recursos as $recurso => $descripcion)
    @php($uso = $clinica->uso($recurso))
    @php($limite = $clinica->limite($recurso))
    @php($porcentaje = $limite ? min(100, (int) round($uso / $limite * 100)) : 0)
    <div class="mb-3">
        <div class="d-flex justify-content-between small"><span>{{ ucfirst($descripcion) }}</span><span class="text-secondary">{{ $uso }} / {{ $limite ?? '∞' }}</span></div>
        <div class="progress" role="progressbar" aria-label="{{ $descripcion }}" aria-valuenow="{{ $porcentaje }}" aria-valuemin="0" aria-valuemax="100" style="height: .5rem">
            <div class="progress-bar {{ $porcentaje >= 100 ? 'bg-danger' : ($porcentaje >= 80 ? 'bg-warning' : 'clinica-barra-uso') }}" style="width: {{ $porcentaje }}%"></div>
        </div>
    </div>
@endforeach
