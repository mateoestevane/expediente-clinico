@extends('plantilla')
@section('titulo', 'Iniciar sesión')
@section('contenido')
    <div class="clinica-ingreso">
        <div class="card">
            <div class="card-body p-4 p-sm-5">
                <h1 class="h3 mb-4">Iniciar sesión</h1>
                <form method="post" action="{{ route('login.entrar') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="correo" class="form-label">Correo</label>
                        <input id="correo" name="correo" type="email" class="form-control" autocomplete="username" value="{{ old('correo') }}" required autofocus>
                    </div>
                    <div class="mb-4">
                        <label for="contrasena" class="form-label">Contraseña</label>
                        <input id="contrasena" name="contrasena" type="password" class="form-control" autocomplete="current-password" required>
                    </div>
                    <button class="btn btn-primary w-100">Entrar</button>
                </form>
                <p class="small text-secondary text-center mt-3 mb-0">¿Tu clínica aún no tiene cuenta? <a href="{{ route('registro') }}">Regístrala gratis</a></p>
            </div>
        </div>
    </div>
@endsection
