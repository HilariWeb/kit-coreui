@extends('layouts.app')

@section('title', 'Editar Usuario')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('users.index') }}" class="text-decoration-none">Usuarios</a></li>
    <li class="breadcrumb-item active" aria-current="page">Editar Usuario</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8 col-xl-7">
        <div class="card border-0 shadow-sm">
            <!-- Card Header: Verde Éxito (btn-success / bg-success) -->
            <div class="card-header bg-success text-white py-3 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-pencil-square fs-4"></i>
                    <div>
                        <h5 class="card-title mb-0 fw-bold">Modificar Usuario: {{ $user->name }}</h5>
                        <small class="text-white-50">Actualiza los datos del usuario o renueva sus credenciales</small>
                    </div>
                </div>
                <a href="{{ route('users.index') }}" class="btn btn-sm btn-light text-success fw-semibold">
                    <i class="bi bi-arrow-left me-1"></i> Volver al listado
                </a>
            </div>

            <!-- Form Body -->
            <div class="card-body p-4">
                <form action="{{ route('users.update', $user) }}" method="POST" novalidate>
                    @csrf
                    @method('PUT')

                    <!-- Name Field -->
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold text-body">
                            Nombre Completo <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-body-tertiary border-end-0">
                                <i class="bi bi-person text-body-secondary"></i>
                            </span>
                            <input type="text" 
                                   class="form-control border-start-0 @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name', $user->name) }}" 
                                   required 
                                   autofocus>
                            @error('name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Email Field -->
                    <div class="mb-4">
                        <label for="email" class="form-label fw-semibold text-body">
                            Correo Electrónico <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-body-tertiary border-end-0">
                                <i class="bi bi-envelope text-body-secondary"></i>
                            </span>
                            <input type="email" 
                                   class="form-control border-start-0 @error('email') is-invalid @enderror" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email', $user->email) }}" 
                                   required>
                            @error('email')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Intelligent Password Update Callout -->
                    <div class="p-3 bg-body-tertiary rounded-3 border mb-3">
                        <div class="d-flex align-items-center gap-2 text-success fw-semibold mb-1">
                            <i class="bi bi-shield-lock-fill"></i>
                            <span>Cambio opcional de contraseña</span>
                        </div>
                        <p class="text-body-secondary small mb-0">
                            Deja estos campos vacíos si deseas conservar la contraseña actual del usuario. Si especificas una nueva contraseña, se actualizará de forma segura.
                        </p>
                    </div>

                    <div class="row">
                        <!-- Password Field (Nullable) -->
                        <div class="col-12 col-md-6 mb-3">
                            <label for="password" class="form-label fw-semibold text-body">
                                Nueva Contraseña <small class="text-body-secondary font-monospace">(Opcional)</small>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-body-tertiary border-end-0">
                                    <i class="bi bi-lock text-body-secondary"></i>
                                </span>
                                <input type="password" 
                                       class="form-control border-start-0 @error('password') is-invalid @enderror" 
                                       id="password" 
                                       name="password" 
                                       placeholder="Dejar vacío para no cambiar">
                                @error('password')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Password Confirmation Field -->
                        <div class="col-12 col-md-6 mb-4">
                            <label for="password_confirmation" class="form-label fw-semibold text-body">
                                Confirmar Nueva Contraseña
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-body-tertiary border-end-0">
                                    <i class="bi bi-shield-check text-body-secondary"></i>
                                </span>
                                <input type="password" 
                                       class="form-control border-start-0" 
                                       id="password_confirmation" 
                                       name="password_confirmation" 
                                       placeholder="Repetir si se cambia">
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons: Verde Éxito (btn-success) -->
                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                            Cancelar
                        </a>
                        <button type="submit" class="btn btn-success text-white d-inline-flex align-items-center gap-2 shadow-sm">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Actualizar Usuario</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
