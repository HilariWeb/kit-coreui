@extends('layouts.auth')

@section('title', 'Restablecer Contraseña')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body p-4 p-sm-5">
        <div class="text-center mb-4">
            <div class="badge bg-success-subtle text-success p-3 rounded-circle mb-3">
                <i class="bi bi-shield-lock-fill fs-3"></i>
            </div>
            <h3 class="fw-bold mb-1">Nueva Contraseña</h3>
            <p class="text-body-secondary small">Crea una contraseña segura para tu cuenta</p>
        </div>

        <form method="POST" action="{{ route('password.update') }}" novalidate>
            @csrf

            <input type="hidden" name="token" value="{{ $token }}">

            <!-- Email Input -->
            <div class="mb-3">
                <label for="email" class="form-label fw-semibold small">Correo Electrónico</label>
                <div class="input-group">
                    <span class="input-group-text bg-body-tertiary border-end-0">
                        <i class="bi bi-envelope text-body-secondary"></i>
                    </span>
                    <input type="email" 
                           class="form-control border-start-0 @error('email') is-invalid @enderror" 
                           id="email" 
                           name="email" 
                           value="{{ old('email', $email) }}" 
                           required 
                           readonly>
                    @error('email')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Password Input -->
            <div class="mb-3">
                <label for="password" class="form-label fw-semibold small">Nueva Contraseña</label>
                <div class="input-group">
                    <span class="input-group-text bg-body-tertiary border-end-0">
                        <i class="bi bi-lock text-body-secondary"></i>
                    </span>
                    <input type="password" 
                           class="form-control border-start-0 @error('password') is-invalid @enderror" 
                           id="password" 
                           name="password" 
                           placeholder="Mínimo 8 caracteres" 
                           required 
                           autofocus>
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Password Confirmation -->
            <div class="mb-4">
                <label for="password_confirmation" class="form-label fw-semibold small">Confirmar Nueva Contraseña</label>
                <div class="input-group">
                    <span class="input-group-text bg-body-tertiary border-end-0">
                        <i class="bi bi-shield-check text-body-secondary"></i>
                    </span>
                    <input type="password" 
                           class="form-control border-start-0" 
                           id="password_confirmation" 
                           name="password_confirmation" 
                           placeholder="Repita su contraseña" 
                           required>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold d-flex align-items-center justify-content-center gap-2">
                <i class="bi bi-check2-circle"></i>
                <span>Restablecer Contraseña</span>
            </button>
        </form>

        <div class="text-center mt-4 pt-2 border-top small">
            <a href="{{ route('login') }}" class="text-body-secondary text-decoration-none">
                Volver a Iniciar Sesión
            </a>
        </div>
    </div>
</div>
@endsection
