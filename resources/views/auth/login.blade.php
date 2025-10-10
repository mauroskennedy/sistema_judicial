@extends('layouts.app')

@section('content')
<div class="login-wrapper">
    <!-- LADO IZQUIERDO -->
    <div class="login-left">
        <div class="text-center">
            <img src="{{ asset('images/logo.jfif') }}" alt="Logo" class="login-logo mb-3">
            <h2 class="fw-bold text-uppercase">SISTEMA DE DIGITALIZACIÓN JUDICIAL</h2>
            <p class="mt-2 fs-5">Dirección Departamental de La Paz - El Alto</p>
        </div>
    </div>

    <!-- LADO DERECHO -->
    <div class="login-right">
        <h4 class="text-center mb-4">Gestión y Consulta de Expedientes Digitales</h4>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group mb-3">
                <label for="email">Usuario</label>
                <input id="email" type="email"
                       class="form-control @error('email') is-invalid @enderror"
                       name="email" value="{{ old('email') }}" required autofocus>
                @error('email')
                    <span class="invalid-feedback" role="alert">
                        <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label for="password">Contraseña</label>
                <input id="password" type="password"
                       class="form-control @error('password') is-invalid @enderror"
                       name="password" required>
                @error('password')
                    <span class="invalid-feedback" role="alert">
                       <strong>{{ $message }}</strong>
                    </span>
                @enderror
            </div>

            <div class="form-check mb-3">
                <input type="checkbox" class="form-check-input" name="remember" id="remember"
                    {{ old('remember') ? 'checked' : '' }}>
                <label class="form-check-label" for="remember">Recuérdame</label>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2">
                Ingresar
            </button>

            <div class="text-center mt-3">
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}">
                        ¿Olvidaste tu contraseña?
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>
@endsection
