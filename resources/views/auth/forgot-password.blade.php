@extends('layouts.auth')

@section('title', 'Recuperar Contraseña')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body p-4 p-sm-5">
        <div class="text-center mb-4">
            <div class="badge bg-warning-subtle text-warning-emphasis p-3 rounded-circle mb-3">
                <i class="bi bi-key-fill fs-3"></i>
            </div>
            <h3 class="fw-bold mb-1">Recuperar Contraseña</h3>
            <p class="text-body-secondary small">Ingresa tu correo y te enviaremos un enlace de restablecimiento</p>
        </div>

        <form method="POST" action="{{ route('password.email') }}" novalidate>
            @csrf

            <!-- Email Input -->
            <div class="mb-4">
                <label for="email" class="form-label fw-semibold small">Correo Electrónico</label>
                <div class="input-group">
                    <span class="input-group-text bg-body-tertiary border-end-0">
                        <i class="bi bi-envelope text-body-secondary"></i>
                    </span>
                    <input type="email" 
                           class="form-control border-start-0 @error('email') is-invalid @enderror" 
                           id="email" 
                           name="email" 
                           value="{{ old('email') }}" 
                           placeholder="nombre@ejemplo.com" 
                           required 
                           autofocus>
                    @error('email')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold d-flex align-items-center justify-content-center gap-2">
                <i class="bi bi-send-fill"></i>
                <span>Enviar Enlace de Recuperación</span>
            </button>
        </form>

        <!-- Back to Login Link -->
        <div class="text-center mt-4 pt-2 border-top small">
            <a href="{{ route('login') }}" class="text-body-secondary text-decoration-none d-inline-flex align-items-center gap-1">
                <i class="bi bi-arrow-left"></i>
                <span>Volver a iniciar sesión</span>
            </a>
        </div>
    </div>
</div>
@endsection
