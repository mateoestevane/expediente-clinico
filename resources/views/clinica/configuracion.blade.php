@extends('plantilla')
@section('titulo', 'Mi clínica')
@section('contenido')
<h1 class="h3 mb-4">Mi clínica</h1>
<div class="row g-3">
    <div class="col-lg-7">
        <form method="post" action="{{ route('clinica.update') }}" class="card">@csrf @method('PUT')
            <div class="card-body">
                <h2 class="h5">Datos generales</h2>
                <p class="small text-secondary">Aparecen en el encabezado de las recetas.</p>
                <div class="row g-3">
                    <div class="col-12"><label for="nombre" class="form-label">Nombre *</label><input id="nombre" name="nombre" class="form-control" value="{{ old('nombre', $clinica->nombre) }}" required></div>
                    <div class="col-md-6"><label for="telefono" class="form-label">Teléfono</label><input id="telefono" name="telefono" class="form-control" value="{{ old('telefono', $clinica->telefono) }}"></div>
                    <div class="col-md-6"><label for="correo_contacto" class="form-label">Correo de contacto</label><input id="correo_contacto" name="correo_contacto" type="email" class="form-control" value="{{ old('correo_contacto', $clinica->correo_contacto) }}"></div>
                    <div class="col-12"><label for="direccion" class="form-label">Dirección</label><input id="direccion" name="direccion" class="form-control" value="{{ old('direccion', $clinica->direccion) }}"></div>
                </div>
            </div>
            <div class="card-footer bg-white"><button class="btn btn-primary">Guardar</button></div>
        </form>
    </div>
    <div class="col-lg-5">
        <div class="card mb-3"><div class="card-body">@include('uso-plan', ['clinica' => $clinica, 'recursos' => $recursos])</div></div>
        <div class="card"><div class="card-body">
            <h2 class="h5">Comparar planes</h2>
            <div class="table-responsive"><table class="table table-sm mb-0"><thead><tr><th></th>@foreach($planes as $plan)<th>{{ $plan['nombre'] }}</th>@endforeach</tr></thead><tbody>
                @foreach($recursos as $recurso => $descripcion)
                    <tr><td>{{ ucfirst($descripcion) }}</td>@foreach($planes as $plan)<td>{{ $plan['limites'][$recurso] ?? 'Sin límite' }}</td>@endforeach</tr>
                @endforeach
                <tr><td>Precio</td>@foreach($planes as $plan)<td>{{ $plan['precio'] ? '$'.number_format($plan['precio']).'/mes' : 'Gratis' }}</td>@endforeach</tr>
            </tbody></table></div>
            <p class="small text-secondary mt-3 mb-0">Los planes de pago estarán disponibles pronto. Si necesitas más capacidad, escríbenos.</p>
        </div></div>
    </div>
</div>
@endsection
