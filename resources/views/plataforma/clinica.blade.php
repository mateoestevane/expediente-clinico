@extends('plataforma.plantilla')
@section('titulo', $clinica->nombre)
@section('contenido')
<p class="mb-2"><a href="{{ route('plataforma.panel') }}">← Clínicas</a></p>
<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3 mb-1">{{ $clinica->nombre }}</h1>
        <p class="text-secondary mb-0">Registrada el {{ $clinica->created_at->format('d/m/Y H:i') }} · {{ $clinica->slug }}</p>
    </div>
    <span class="badge rounded-pill fs-6 {{ $clinica->activa ? 'bg-success-subtle text-success-emphasis' : 'bg-danger-subtle text-danger-emphasis' }}">{{ $clinica->activa ? 'Activa' : 'Suspendida' }}</span>
</div>
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card mb-3"><div class="card-body">
            <h2 class="h5">Contacto</h2>
            <div class="row g-2">
                <div class="col-md-4"><strong>Teléfono:</strong> {{ $clinica->telefono ?: '—' }}</div>
                <div class="col-md-8"><strong>Correo:</strong> {{ $clinica->correo_contacto ?: '—' }}</div>
            </div>
        </div></div>
        <div class="card"><div class="card-body">
            <h2 class="h5">Cuentas creadas</h2>
            <div class="table-responsive"><table class="table mb-0"><thead><tr><th>Nombre</th><th>Correo</th><th>Rol</th><th>Alta</th><th>Estado</th></tr></thead><tbody>
            @foreach($cuentas as $cuenta)<tr><td>{{ $cuenta->nombre }}</td><td>{{ $cuenta->correo }}</td><td>{{ \App\Models\User::ROLES[$cuenta->rol] ?? $cuenta->rol }}</td><td class="text-nowrap">{{ $cuenta->created_at?->format('d/m/Y') }}</td><td>{{ $cuenta->activo ? 'Activa' : 'Inactiva' }}</td></tr>@endforeach
            </tbody></table></div>
        </div></div>
    </div>
    <div class="col-lg-4">
        <form method="post" action="{{ route('plataforma.clinicas.update', $clinica) }}" class="card">@csrf @method('PATCH')
            <div class="card-body">
                <h2 class="h5">Plan y estado</h2>
                <div class="mb-3"><label for="plan" class="form-label">Plan</label><select id="plan" name="plan" class="form-select">@foreach($planes as $clave => $plan)<option value="{{ $clave }}" @selected($clinica->plan === $clave)>{{ $plan['nombre'] }}</option>@endforeach</select></div>
                <div class="mb-3"><label for="activa" class="form-label">Estado</label><select id="activa" name="activa" class="form-select"><option value="1" @selected($clinica->activa)>Activa</option><option value="0" @selected(! $clinica->activa)>Suspendida (nadie de la clínica puede entrar)</option></select></div>
                @if($alLimite)
                    <div class="alert alert-warning small mb-0">Llegó al límite de su plan en: {{ collect($alLimite)->map(fn ($r) => $recursos[$r])->join(', ') }}. Buena candidata para el plan de pago.</div>
                @endif
            </div>
            <div class="card-footer bg-white"><button class="btn btn-primary">Guardar</button></div>
        </form>
    </div>
</div>
@endsection
