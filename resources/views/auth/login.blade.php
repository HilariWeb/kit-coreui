@extends('layouts.auth')

@section('title', 'Iniciar Sesión')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body p-4 p-sm-5">
        <div class="text-center mb-4">
            <div class="badge bg-primary-subtle text-primary p-3 rounded-circle mb-3">
                <i class="bi bi-box-arrow-in-right fs-3"></i>
            </div>
            <h3 class="fw-bold mb-1">Iniciar Sesión</h3>
            <p class="text-body-secondary small">Ingresa tus credenciales para acceder al panel</p>
        </div>

        <form method="POST" action="{{ route('login') }}" novalidate>
            @csrf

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
                           required 
                           autofocus>
                    @error('email')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Password Input -->
            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center">
                    <label for="password" class="form-label fw-semibold small mb-0">Contraseña</label>
                    <a href="{{ route('password.request') }}" class="small text-decoration-none">¿Olvidaste tu contraseña?</a>
                </div>
                <div class="input-group mt-1">
                    <span class="input-group-text bg-body-tertiary border-end-0">
                        <i class="bi bi-lock text-body-secondary"></i>
                    </span>
                    <input type="password" 
                           class="form-control border-start-0 @error('password') is-invalid @enderror" 
                           id="password" 
                           name="password" 
                           placeholder="••••••••" 
                           required>
                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <!-- Remember Me -->
            <div class="mb-4 form-check">
                <input type="checkbox" class="form-check-input" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                <label class="form-check-label small text-body-secondary" for="remember">Mantener sesión iniciada</label>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold d-flex align-items-center justify-content-center gap-2">
                <i class="bi bi-box-arrow-in-right"></i>
                <span>Ingresar al Sistema</span>
            </button>
        </form>

        <!-- Registration Link -->
        <div class="text-center mt-4 pt-2 border-top small text-body-secondary">
            ¿Aún no tienes una cuenta? 
            <a href="{{ route('register') }}" class="text-primary fw-semibold text-decoration-none">Regístrate aquí</a>
        </div>
    </div>
</div>
@endsection
