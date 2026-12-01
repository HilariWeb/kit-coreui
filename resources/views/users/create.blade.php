@extends('layouts.app')

@section('title', 'Crear Usuario')

@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('users.index') }}" class="text-decoration-none">Usuarios</a></li>
    <li class="breadcrumb-item active" aria-current="page">Crear Usuario</li>
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8 col-xl-7">
        <div class="card border-0 shadow-sm">
            <!-- Card Header: Azul Primario -->
            <div class="card-header bg-primary text-white py-3 d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-person-plus-fill fs-4"></i>
                    <div>
                        <h5 class="card-title mb-0 fw-bold">Registrar Nuevo Usuario</h5>
                        <small class="text-white-50">Completa la información requerida para el alta de cuenta</small>
                    </div>
                </div>
                <a href="{{ route('users.index') }}" class="btn btn-sm btn-light text-primary fw-semibold">
                    <i class="bi bi-arrow-left me-1"></i> Volver al listado
                </a>
            </div>

            <!-- Form Body -->
            <div class="card-body p-4">
                <form action="{{ route('users.store') }}" method="POST" novalidate>
                    @csrf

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
                                   value="{{ old('name') }}" 
                                   placeholder="Ej: Carlos Gómez" 
                                   required 
                                   autofocus>
                            @error('name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Email Field -->
                    <div class="mb-3">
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
                                   value="{{ old('email') }}" 
                                   placeholder="usuario@dominio.com" 
                                   required>
                            @error('email')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <!-- Password Field -->
                        <div class="col-12 col-md-6 mb-3">
                            <label for="password" class="form-label fw-semibold text-body">
                                Contraseña <span class="text-danger">*</span>
                            </label>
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

                        <!-- Password Confirmation Field -->
                        <div class="col-12 col-md-6 mb-4">
                            <label for="password_confirmation" class="form-label fw-semibold text-body">
                                Confirmar Contraseña <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text bg-body-tertiary border-end-0">
                                    <i class="bi bi-shield-check text-body-secondary"></i>
                                </span>
                                <input type="password" 
                                       class="form-control border-start-0" 
                                       id="password_confirmation" 
                                       name="password_confirmation" 
                                       placeholder="Repita la contraseña" 
                                       required>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="d-flex justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                            Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-2 shadow-sm">
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Guardar Usuario</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
