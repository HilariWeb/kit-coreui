@extends('layouts.auth')

@section('title', 'Registro de Usuario')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body p-4 p-sm-5">
        <div class="text-center mb-4">
            <div class="badge bg-primary-subtle text-primary p-3 rounded-circle mb-3">
                <i class="bi bi-person-plus-fill fs-3"></i>
            </div>
            <h3 class="fw-bold mb-1">Crear Cuenta</h3>
            <p class="text-body-secondary small">Únete al panel administrativo de CoreUI</p>
        </div>

        <form method="POST" action="{{ route('register') }}" novalidate>
            @csrf

            <!-- Name Input -->
            <div class="mb-3">
                <label for="name" class="form-label fw-semibold small">Nombre Completo</label>
                <div class="input-group">
                    <span class="input-group-text bg-body-tertiary border-end-0">
                        <i class="bi bi-person text-body-secondary"></i>
                    </span>
                    <input type="text" 
                           class="form-control border-start-0 @error('name') is-invalid @enderror" 
                           id="name" 
                           name="name" 
                           value="{{ old('name') }}" 
                           placeholder="Juan Pérez" 
                           required 
                           autofocus>
                    @error('name')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>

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
                           value="{{ old('email') }}" 
                           placeholder="nombre@ejemplo.com" 
                           required>
                    @error('email')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Password Input -->
            <div class="mb-3">
                <label for="password" class="form-label fw-semibold small">Contraseña</label>
                <div class="input-group">
                    <span class="input-group-text bg-body-tertiary border-end-0">
                        <i class="bi bi-lock text-body-secondary"></i>
                    </span>
                    <input type="password" 
                           class="form-control border-start-0 @error('password') is-invalid @enderror" 
                           id="password" 
                           name="password" 
                           placeholder="Mínimo 8 caracteres" 
                           required>
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Password Confirmation -->
            <div class="mb-4">
                <label for="password_confirmation" class="form-label fw-semibold small">Confirmar Contraseña</label>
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
                <i class="bi bi-check-circle-fill"></i>
                <span>Registrarme</span>
            </button>
        </form>

        <!-- Login Link -->
        <div class="text-center mt-4 pt-2 border-top small text-body-secondary">
            ¿Ya tienes una cuenta? 
            <a href="{{ route('login') }}" class="text-primary fw-semibold text-decoration-none">Inicia sesión</a>
        </div>
    </div>
</div>
@endsection
