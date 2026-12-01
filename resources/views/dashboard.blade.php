@extends('layouts.app')

@section('title', 'Dashboard')

@section('breadcrumbs')
    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
@endsection

@section('content')
<!-- Row 1: The 4 CoreUI Iconic Colored Stat Cards -->
<div class="row g-3 g-md-4 mb-4">
    <!-- Card 1: Primary (Users) -->
    <div class="col-sm-6 col-xl-3">
        <div class="card text-white bg-primary shadow-sm border-0 overflow-hidden" style="background-color: #5856d6 !important;">
            <div class="card-body pb-0 d-flex justify-content-between align-items-start">
                <div>
                    <div class="fs-4 fw-bold lh-1 mb-1">
                        {{ $totalUsers }} <span class="fs-6 fw-normal text-white-50">(100% <i class="bi bi-arrow-up"></i>)</span>
                    </div>
                    <div class="small text-white-50 text-uppercase fw-semibold" style="letter-spacing: 0.04em;">Usuarios Registrados</div>
                </div>
                <div class="dropdown">
                    <button class="btn btn-transparent text-white p-0" type="button" data-coreui-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li><a class="dropdown-item" href="{{ route('users.index') }}">Ver usuarios</a></li>
                        <li><a class="dropdown-item" href="{{ route('users.create') }}">Crear usuario</a></li>
                    </ul>
                </div>
            </div>
            <!-- Sparkline Wave SVG -->
            <div class="mt-2" style="height: 70px;">
                <svg viewBox="0 0 300 70" preserveAspectRatio="none" style="width: 100%; height: 100%;">
                    <path d="M0,45 Q50,65 90,30 T180,38 T240,15 T300,28 L300,70 L0,70 Z" fill="rgba(255,255,255,0.2)"/>
                    <path d="M0,45 Q50,65 90,30 T180,38 T240,15 T300,28" fill="none" stroke="#ffffff" stroke-width="2"/>
                    <circle cx="90" cy="30" r="3.5" fill="#ffffff"/>
                    <circle cx="180" cy="38" r="3.5" fill="#ffffff"/>
                    <circle cx="240" cy="15" r="3.5" fill="#ffffff"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Card 2: Info (PHP / Laravel) -->
    <div class="col-sm-6 col-xl-3">
        <div class="card text-white bg-info shadow-sm border-0 overflow-hidden" style="background-color: #39f !important;">
            <div class="card-body pb-0 d-flex justify-content-between align-items-start">
                <div>
                    <div class="fs-4 fw-bold lh-1 mb-1">
                        PHP {{ PHP_MAJOR_VERSION }}.{{ PHP_MINOR_VERSION }} <span class="fs-6 fw-normal text-white-50">(L{{ app()->version() }} <i class="bi bi-arrow-up"></i>)</span>
                    </div>
                    <div class="small text-white-50 text-uppercase fw-semibold" style="letter-spacing: 0.04em;">Entorno de Ejecución</div>
                </div>
                <div class="dropdown">
                    <button class="btn btn-transparent text-white p-0" type="button" data-coreui-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li><a class="dropdown-item" href="javascript:void(0)">Ambiente: {{ app()->environment() }}</a></li>
                        <li><a class="dropdown-item" href="javascript:void(0)">Debug: {{ config('app.debug') ? 'Activo' : 'Inactivo' }}</a></li>
                    </ul>
                </div>
            </div>
            <!-- Sparkline Wave SVG -->
            <div class="mt-2" style="height: 70px;">
                <svg viewBox="0 0 300 70" preserveAspectRatio="none" style="width: 100%; height: 100%;">
                    <path d="M0,50 Q40,20 100,35 T200,18 T300,40 L300,70 L0,70 Z" fill="rgba(255,255,255,0.2)"/>
                    <path d="M0,50 Q40,20 100,35 T200,18 T300,40" fill="none" stroke="#ffffff" stroke-width="2"/>
                    <circle cx="100" cy="35" r="3.5" fill="#ffffff"/>
                    <circle cx="200" cy="18" r="3.5" fill="#ffffff"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Card 3: Warning (Database) -->
    <div class="col-sm-6 col-xl-3">
        <div class="card text-white bg-warning shadow-sm border-0 overflow-hidden" style="background-color: #f9b115 !important;">
            <div class="card-body pb-0 d-flex justify-content-between align-items-start">
                <div>
                    <div class="fs-4 fw-bold lh-1 mb-1">
                        {{ strtoupper(config('database.default')) }} <span class="fs-6 fw-normal text-white-50">(100% <i class="bi bi-check2"></i>)</span>
                    </div>
                    <div class="small text-white-50 text-uppercase fw-semibold" style="letter-spacing: 0.04em;">Base de Datos Conectada</div>
                </div>
                <div class="dropdown">
                    <button class="btn btn-transparent text-white p-0" type="button" data-coreui-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li><a class="dropdown-item" href="javascript:void(0)">Driver: {{ config('database.default') }}</a></li>
                        <li><a class="dropdown-item" href="{{ route('users.index') }}">Ver registros</a></li>
                    </ul>
                </div>
            </div>
            <!-- Sparkline Wave SVG -->
            <div class="mt-2" style="height: 70px;">
                <svg viewBox="0 0 300 70" preserveAspectRatio="none" style="width: 100%; height: 100%;">
                    <path d="M0,35 Q60,60 140,25 T240,48 T300,15 L300,70 L0,70 Z" fill="rgba(255,255,255,0.2)"/>
                    <path d="M0,35 Q60,60 140,25 T240,48 T300,15" fill="none" stroke="#ffffff" stroke-width="2"/>
                    <circle cx="140" cy="25" r="3.5" fill="#ffffff"/>
                    <circle cx="240" cy="48" r="3.5" fill="#ffffff"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Card 4: Danger (Locale) -->
    <div class="col-sm-6 col-xl-3">
        <div class="card text-white bg-danger shadow-sm border-0 overflow-hidden" style="background-color: #e55353 !important;">
            <div class="card-body pb-0 d-flex justify-content-between align-items-start">
                <div>
                    <div class="fs-4 fw-bold lh-1 mb-1">
                        Español (es) <span class="fs-6 fw-normal text-white-50">(100% <i class="bi bi-globe"></i>)</span>
                    </div>
                    <div class="small text-white-50 text-uppercase fw-semibold" style="letter-spacing: 0.04em;">Idioma y Localización</div>
                </div>
                <div class="dropdown">
                    <button class="btn btn-transparent text-white p-0" type="button" data-coreui-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-three-dots-vertical"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                        <li><a class="dropdown-item" href="javascript:void(0)">Zona: {{ config('app.timezone') }}</a></li>
                        <li><a class="dropdown-item" href="javascript:void(0)">Fallback: es</a></li>
                    </ul>
                </div>
            </div>
            <!-- Sparkline Bars SVG -->
            <div class="mt-2 d-flex align-items-end justify-content-between px-3" style="height: 70px; padding-bottom: 8px;">
                <div style="width: 6%; height: 35%; background: rgba(255,255,255,0.4); border-radius: 2px;"></div>
                <div style="width: 6%; height: 60%; background: rgba(255,255,255,0.6); border-radius: 2px;"></div>
                <div style="width: 6%; height: 45%; background: rgba(255,255,255,0.5); border-radius: 2px;"></div>
                <div style="width: 6%; height: 85%; background: rgba(255,255,255,0.8); border-radius: 2px;"></div>
                <div style="width: 6%; height: 70%; background: rgba(255,255,255,0.7); border-radius: 2px;"></div>
                <div style="width: 6%; height: 95%; background: #ffffff; border-radius: 2px;"></div>
                <div style="width: 6%; height: 50%; background: rgba(255,255,255,0.5); border-radius: 2px;"></div>
                <div style="width: 6%; height: 80%; background: rgba(255,255,255,0.7); border-radius: 2px;"></div>
                <div style="width: 6%; height: 65%; background: rgba(255,255,255,0.6); border-radius: 2px;"></div>
                <div style="width: 6%; height: 90%; background: #ffffff; border-radius: 2px;"></div>
            </div>
        </div>
    </div>
</div>

<!-- Row 2: Official CoreUI Traffic Chart Card -->
<div class="card mb-4 traffic-chart-card shadow-sm">
    <div class="card-body">
        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
            <div>
                <h4 class="card-title mb-0 fw-bold text-body">Traffic</h4>
                <div class="small text-body-secondary">Octubre 2025 - Abril 2026 &bull; Estadísticas de rendimiento</div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <div class="btn-group btn-group-sm" role="group" aria-label="Filtro temporal">
                    <input type="radio" class="btn-check" name="trafficPeriod" id="dayPeriod" autocomplete="off">
                    <label class="btn btn-outline-secondary" for="dayPeriod">Día</label>
                    <input type="radio" class="btn-check" name="trafficPeriod" id="monthPeriod" autocomplete="off" checked>
                    <label class="btn btn-outline-secondary active" for="monthPeriod">Mes</label>
                    <input type="radio" class="btn-check" name="trafficPeriod" id="yearPeriod" autocomplete="off">
                    <label class="btn btn-outline-secondary" for="yearPeriod">Año</label>
                </div>
                <button type="button" class="btn btn-sm btn-primary" title="Descargar reporte">
                    <i class="bi bi-cloud-arrow-down-fill"></i>
                </button>
            </div>
        </div>

        <!-- Interactive Chart.js Canvas -->
        <div style="height: 300px; width: 100%;">
            <canvas id="trafficMainChart"></canvas>
        </div>
    </div>

    <!-- Traffic Footer Metrics (Exact CoreUI Demo Bars) -->
    <div class="card-footer bg-body-tertiary border-top py-3">
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3 text-center">
            <div class="col">
                <div class="text-body-secondary small">Visitas</div>
                <div class="fw-bold fs-5">29.703 Usuarios (40%)</div>
                <div class="progress progress-thin mt-2" style="height: 4px;">
                    <div class="progress-bar bg-success" role="progressbar" style="width: 40%" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
            <div class="col">
                <div class="text-body-secondary small">Usuarios Únicos</div>
                <div class="fw-bold fs-5">24.093 Usuarios (20%)</div>
                <div class="progress progress-thin mt-2" style="height: 4px;">
                    <div class="progress-bar bg-info" role="progressbar" style="width: 20%" aria-valuenow="20" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
            <div class="col">
                <div class="text-body-secondary small">Páginas Vistas</div>
                <div class="fw-bold fs-5">78.706 Vistas (60%)</div>
                <div class="progress progress-thin mt-2" style="height: 4px;">
                    <div class="progress-bar bg-warning" role="progressbar" style="width: 60%" aria-valuenow="60" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
            <div class="col">
                <div class="text-body-secondary small">Nuevos Usuarios</div>
                <div class="fw-bold fs-5">{{ $totalUsers }} Usuarios (80%)</div>
                <div class="progress progress-thin mt-2" style="height: 4px;">
                    <div class="progress-bar bg-danger" role="progressbar" style="width: 80%" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Row 3: Recent Users Table & Actions -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-transparent py-3 d-flex flex-wrap align-items-center justify-content-between gap-2 border-bottom">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-people-fill text-primary fs-5"></i>
            <h5 class="card-title mb-0 fw-bold text-body">Usuarios Registrados en el Sistema</h5>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('users.create') }}" class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1 shadow-sm">
                <i class="bi bi-person-plus-fill"></i>
                <span>Nuevo Usuario</span>
            </a>
            <a href="{{ route('users.index') }}" class="btn btn-sm btn-outline-secondary">
                <span>Ver todos</span>
                <i class="bi bi-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-4 text-center" style="width: 70px;">#</th>
                        <th>Usuario</th>
                        <th>Correo Electrónico</th>
                        <th>Fecha de Registro</th>
                        <th class="text-center pe-4" style="width: 140px;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentUsers as $user)
                        <tr>
                            <td class="ps-4 text-center fw-semibold text-body-secondary">
                                {{ $loop->iteration }}
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="avatar bg-primary-subtle text-primary fw-bold rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 36px; height: 36px; min-width: 36px; font-size: 0.85rem;">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-semibold text-body">
                                            {{ $user->name }}
                                            @if($user->id === auth()->id())
                                                <span class="badge bg-primary ms-1" style="font-size: 0.7rem;">Tú</span>
                                            @endif
                                        </div>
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
                                <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-success text-white py-1 px-2" title="Editar usuario">
                                    <i class="bi bi-pencil-square"></i>
                                    <span class="ms-1">Editar</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-body-secondary">
                                No hay usuarios registrados aún.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const ctx = document.getElementById('trafficMainChart');
        if (!ctx) return;

        const isDark = document.documentElement.getAttribute('data-coreui-theme') === 'dark';
        const gridColor = isDark ? 'rgba(255, 255, 255, 0.08)' : 'rgba(0, 0, 0, 0.06)';
        const textColor = isDark ? '#94a3b8' : '#64748b';

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Octubre', 'Noviembre', 'Diciembre', 'Enero', 'Febrero', 'Marzo', 'Abril'],
                datasets: [
                    {
                        label: 'Línea de Tráfico Activo',
                        backgroundColor: 'rgba(57, 153, 255, 0.15)',
                        borderColor: '#39f',
                        pointHoverBackgroundColor: '#fff',
                        borderWidth: 2.5,
                        data: [165, 150, 195, 205, 55, 175, 115],
                        fill: true,
                        tension: 0.42
                    },
                    {
                        label: 'Línea de Tendencia General',
                        backgroundColor: 'transparent',
                        borderColor: '#2eb85c',
                        pointHoverBackgroundColor: '#fff',
                        borderWidth: 2.5,
                        data: [192, 185, 105, 88, 140, 180, 155],
                        tension: 0.42
                    }
                ]
            },
            options: {
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false
                    }
                },
                scales: {
                    x: {
                        grid: {
                            color: gridColor
                        },
                        ticks: {
                            color: textColor
                        }
                    },
                    y: {
                        min: 50,
                        max: 230,
                        grid: {
                            color: gridColor
                        },
                        ticks: {
                            color: textColor,
                            stepSize: 50
                        }
                    }
                },
                elements: {
                    point: {
                        radius: 0,
                        hitRadius: 10,
                        hoverRadius: 5
                    }
                }
            }
        });
    });
</script>
@endpush
