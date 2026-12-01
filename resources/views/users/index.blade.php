@extends('layouts.app')

@section('title', 'Gestión de Usuarios')

@section('breadcrumbs')
    <li class="breadcrumb-item active" aria-current="page">Usuarios</li>
@endsection

@section('content')
<div class="row mb-4">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <!-- Header Card -->
            <div class="card-header bg-transparent py-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 border-bottom">
                <div class="d-flex align-items-center gap-2">
                    <div class="bg-primary-subtle text-primary p-2 rounded-3">
                        <i class="bi bi-people-fill fs-4"></i>
                    </div>
                    <div>
                        <h5 class="card-title mb-0 fw-bold text-body">Listado de Usuarios</h5>
                        <small class="text-body-secondary">Gestiona, busca y administra las cuentas de acceso</small>
                    </div>
                </div>
                <div>
                    <a href="{{ route('users.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2 shadow-sm">
                        <i class="bi bi-person-plus-fill"></i>
                        <span>Nuevo Usuario</span>
                    </a>
                </div>
            </div>

            <!-- Search and Filter Bar -->
            <div class="card-body bg-body-tertiary border-bottom py-3">
                <form method="GET" action="{{ route('users.index') }}" class="row g-2 align-items-center">
                    <div class="col-12 col-md-6 col-lg-5">
                        <div class="input-group">
                            <span class="input-group-text bg-body text-body-secondary border-end-0">
                                <i class="bi bi-search"></i>
                            </span>
                            <input type="text" 
                                   name="search" 
                                   class="form-control border-start-0" 
                                   placeholder="Buscar por nombre o correo electrónico..." 
                                   value="{{ request('search') }}">
                            @if(request('search'))
                                <a href="{{ route('users.index') }}" class="btn btn-outline-secondary" title="Limpiar búsqueda">
                                    <i class="bi bi-x-lg"></i>
                                </a>
                            @endif
                            <button type="submit" class="btn btn-primary fw-semibold">
                                Buscar
                            </button>
                        </div>
                    </div>
                </form>

                @if(request('search'))
                    <div class="alert alert-info d-flex align-items-center justify-content-between gap-2 mt-3 mb-0 py-2 px-3" role="alert">
                        <div class="d-flex align-items-center gap-2 small">
                            <i class="bi bi-info-circle-fill fs-6"></i>
                            <span>
                                Filtro activo: <b>"{{ request('search') }}"</b> ({{ $users->total() }} {{ $users->total() === 1 ? 'coincidencia encontrada' : 'coincidencias encontradas' }})
                            </span>
                        </div>
                        <a href="{{ route('users.index') }}" class="btn-close" aria-label="Limpiar búsqueda" title="Limpiar búsqueda"></a>
                    </div>
                @endif
            </div>

            <!-- Users Table -->
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4 text-center" style="width: 70px;">#</th>
                                <th>Usuario</th>
                                <th>Correo Electrónico</th>
                                <th>Fecha de Registro</th>
                                <th class="text-center pe-4" style="width: 180px;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($users as $user)
                                <tr>
                                    <!-- Numeración correlativa continua mediante firstItem() + loop->index -->
                                    <td class="ps-4 text-center fw-semibold text-body-secondary">
                                        {{ $users->firstItem() + $loop->index }}
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="avatar bg-primary-subtle text-primary fw-bold rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 38px; height: 38px; min-width: 38px;">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="fw-semibold text-body">
                                                    {{ $user->name }}
                                                    @if($user->id === auth()->id())
                                                        <span class="badge bg-primary ms-1" style="font-size: 0.7rem;">Tú</span>
                                                    @endif
                                                </div>
                                                <small class="text-body-secondary">ID DB: #{{ $user->id }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="text-body">{{ $user->email }}</span>
                                    </td>
                                    <td class="text-body-secondary small">
                                        {{ $user->created_at ? $user->created_at->format('d/m/Y H:i') : 'N/A' }}
                                    </td>
                                    <td class="text-center pe-4">
                                        <div class="d-inline-flex gap-2 align-items-center">
                                            <!-- Botón de Edición: Verde Éxito (btn-success) -->
                                            <a href="{{ route('users.edit', $user) }}" 
                                               class="btn btn-sm btn-success text-white d-inline-flex align-items-center gap-1 shadow-sm" 
                                               title="Editar usuario">
                                                <i class="bi bi-pencil-square"></i>
                                                <span>Editar</span>
                                            </a>

                                            <!-- Botón de Eliminación: Rojo Peligro (btn-danger) con Protección de Auto-eliminación -->
                                            @if($user->id === auth()->id())
                                                <button type="button" 
                                                        class="btn btn-sm btn-danger disabled opacity-50 shadow-sm" 
                                                        disabled 
                                                        title="No puedes eliminar tu propia cuenta">
                                                    <i class="bi bi-shield-x"></i>
                                                    <span>Eliminar</span>
                                                </button>
                                            @else
                                                <form action="{{ route('users.destroy', $user) }}" 
                                                      method="POST" 
                                                      class="d-inline form-delete-confirm"
                                                      data-user-name="{{ $user->name }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="btn btn-sm btn-danger text-white d-inline-flex align-items-center gap-1 shadow-sm" 
                                                            title="Eliminar usuario">
                                                        <i class="bi bi-trash-fill"></i>
                                                        <span>Eliminar</span>
                                                    </button>
                                                </form>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <div class="text-body-secondary mb-2">
                                            <i class="bi bi-person-x fs-1"></i>
                                        </div>
                                        <h6 class="fw-bold text-body">No se encontraron usuarios</h6>
                                        <p class="text-body-secondary small mb-3">No hay registros que coincidan con el criterio de búsqueda.</p>
                                        @if(request('search'))
                                            <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-primary">
                                                Limpiar Filtros
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Card Footer: Paginación Personalizada Bootstrap 5 -->
            <div class="card-footer bg-body py-3 border-top">
                {{ $users->appends(request()->query())->links('pagination.bootstrap-5') }}
            </div>
        </div>
    </div>
</div>
@endsection
