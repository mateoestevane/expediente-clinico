@extends('plantilla')
@section('titulo', 'Registrar clínica')
@section('contenido')
<div class="clinica-ingreso clinica-ingreso-ancho">
    <div class="card">
        <div class="card-body p-4 p-sm-5">
            <h1 class="h3 mb-1">Registra tu clínica</h1>
            <p class="text-secondary mb-4">Empiezas en el plan gratuito. Tú serás el administrador y después podrás agregar a recepción y a tus médicos.</p>
            <form method="post" action="{{ route('registro.guardar') }}">
                @csrf
                <h2 class="h6 text-uppercase text-secondary fw-bold mb-3">La clínica</h2>
                <div class="row g-3 mb-4">
                    <div class="col-sm-7"><label for="clinica_nombre" class="form-label">Nombre de la clínica *</label><input id="clinica_nombre" name="clinica_nombre" class="form-control" value="{{ old('clinica_nombre') }}" required autofocus></div>
                    <div class="col-sm-5"><label for="clinica_telefono" class="form-label">Teléfono</label><input id="clinica_telefono" name="clinica_telefono" class="form-control" value="{{ old('clinica_telefono') }}"></div>
                </div>
                <h2 class="h6 text-uppercase text-secondary fw-bold mb-3">Tu cuenta de administrador</h2>
                <div class="row g-3 mb-3">
                    <div class="col-sm-6"><label for="nombre" class="form-label">Tu nombre *</label><input id="nombre" name="nombre" class="form-control" autocomplete="name" value="{{ old('nombre') }}" required></div>
                    <div class="col-sm-6"><label for="correo" class="form-label">Correo *</label><input id="correo" name="correo" type="email" class="form-control" autocomplete="username" value="{{ old('correo') }}" required></div>
                    <div class="col-sm-6"><label for="contrasena" class="form-label">Contraseña *</label><input id="contrasena" name="contrasena" type="password" class="form-control" autocomplete="new-password" minlength="8" required><div class="form-text">Mínimo 8 caracteres, con letras y números.</div></div>
                    <div class="col-sm-6"><label for="contrasena_confirmation" class="form-label">Confirmar contraseña *</label><input id="contrasena_confirmation" name="contrasena_confirmation" type="password" class="form-control" autocomplete="new-password" required></div>
                </div>
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" value="1" id="acepto" name="acepto" @checked(old('acepto')) required>
                    <label class="form-check-label" for="acepto">Acepto los términos de uso y el aviso de privacidad. Soy responsable del tratamiento de los datos de mis pacientes.</label>
                </div>
                <button class="btn btn-primary w-100">Crear mi clínica</button>
            </form>
            <p class="small text-secondary text-center mt-3 mb-0">¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a></p>
        </div>
    </div>
</div>
@endsection
