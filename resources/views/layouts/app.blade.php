<!DOCTYPE html>
<html lang="es" data-coreui-theme="light" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | {{ config('app.name', 'CoreUI Starter Kit') }}</title>

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.svg') }}">

    <!-- CoreUI & Plugins CSS -->
    <link rel="stylesheet" href="{{ asset('assets/css/coreui.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendor/sweetalert2/sweetalert2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">

    <!-- Color Modes JS (early execution) -->
    <script src="{{ asset('assets/js/color-modes.js') }}"></script>

    @stack('styles')
</head>
<body>
    <!-- Official Dark Sidebar (CoreUI Demo) -->
    <aside class="sidebar sidebar-dark sidebar-fixed border-end" id="sidebar">
        <!-- Sidebar Brand Header -->
        <div class="sidebar-header border-bottom">
            <a href="{{ route('dashboard') }}" class="sidebar-brand text-decoration-none d-flex align-items-center">
                <svg role="img" aria-label="CoreUI Logo Full" class="sidebar-brand-full" width="115" height="30" viewBox="0 0 312 115" style="height: 28px; width: auto; color: #ffffff;">
                    <g fill="#ffffff">
                        <path fill="#ffffff" d="M96 24.124 57 1.608a12 12 0 0 0-12 0L6 24.124a12.034 12.034 0 0 0-6 10.393V79.55a12.033 12.033 0 0 0 6 10.392l39 22.517a12 12 0 0 0 12 0l39-22.517a12.033 12.033 0 0 0 6-10.392V34.517a12.034 12.034 0 0 0-6-10.393ZM94 79.55a4 4 0 0 1-2 3.464l-39 22.517a4 4 0 0 1-4 0L10 83.014a4 4 0 0 1-2-3.464V34.517a4 4 0 0 1 2-3.464L49 8.536a4 4 0 0 1 4 0l39 22.517a4 4 0 0 1 2 3.464V79.55Z"/>
                        <path fill="#ffffff" d="M74.022 70.071h-2.866a4 4 0 0 0-1.925.494L51.95 80.05 32 68.531V45.554l19.95-11.519 17.29 9.455a4 4 0 0 0 1.919.49h2.863a2 2 0 0 0 2-2v-2.71a2 2 0 0 0-1.04-1.756L55.793 27.02a8.04 8.04 0 0 0-7.843.09L28 38.626a8.025 8.025 0 0 0-4 6.929V68.53a8 8 0 0 0 4 6.928l19.95 11.519a8.043 8.043 0 0 0 7.843.088l19.19-10.532a2 2 0 0 0 1.038-1.753v-2.71a2 2 0 0 0-2-2Z"/>
                        <g transform="translate(118 33)" fill="#ffffff">
                            <path fill="#ffffff" d="M50.745.428c-8.28.01-14.99 6.72-15 15v17.277c0 8.285 6.715 15 15 15 8.284 0 15-6.715 15-15V15.428c-.01-8.28-6.72-14.99-15-15Zm7 32.277a7 7 0 0 1-14 0V15.428a7 7 0 0 1 14 0v17.277ZM14.079 8.488a7.01 7.01 0 0 1 7.868 6.075.99.99 0 0 0 .984.865h6.03a1.01 1.01 0 0 0 1-1.097C29.354 6.206 22.38.046 14.243.447 6.161 1-.086 7.762 0 15.864V32.27c-.087 8.101 6.161 14.864 14.244 15.416 8.137.401 15.11-5.759 15.716-13.883a1.01 1.01 0 0 0-.999-1.098h-6.03a.99.99 0 0 0-.985.865 7.01 7.01 0 0 1-7.868 6.076A7.164 7.164 0 0 1 8 32.461V15.672a7.164 7.164 0 0 1 6.079-7.184ZM96.922 27.994a12.158 12.158 0 0 0 7.184-11.077v-3.7c0-6.71-5.44-12.15-12.149-12.15H75a1 1 0 0 0-1 1v44a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1v-17h6.621l7.916 17.413a1 1 0 0 0 .91.587h6.591a1 1 0 0 0 .91-1.414l-8.026-17.659Zm-.816-11.077a4.154 4.154 0 0 1-4.148 4.15h-9.852v-12h9.852a4.154 4.154 0 0 1 4.148 4.15v3.7ZM139 1.067h-26a1 1 0 0 0-1 1v44a1 1 0 0 0 1 1h26a1 1 0 0 0 1-1v-6a1 1 0 0 0-1-1h-19v-12h13a1 1 0 0 0 1-1v-6a1 1 0 0 0-1-1h-13v-10h19a1 1 0 0 0 1-1v-6a1 1 0 0 0-1-1ZM177 1.067h-6a1 1 0 0 0-1 1v22.647a7.007 7.007 0 1 1-14 0V2.067a1 1 0 0 0-1-1h-6a1 1 0 0 0-1 1v22.647a15.003 15.003 0 1 0 30 0V2.067a1 1 0 0 0-1-1Z"/>
                            <rect fill="#ffffff" width="8" height="38" x="186" y="1.067" rx="1"/>
                        </g>
                    </g>
                </svg>
            </a>
            <button class="btn-close d-lg-none ms-auto btn-close-white" type="button" aria-label="Cerrar menú" onclick="toggleSidebar()"></button>
        </div>

        <!-- Sidebar Navigation -->
        <ul class="sidebar-nav">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <i class="bi bi-speedometer2 me-2"></i>
                    <span>Dashboard</span>
                    <span class="badge badge-sm bg-info ms-auto">NEW</span>
                </a>
            </li>

            <li class="nav-title">Administración</li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                    <i class="bi bi-people me-2"></i>
                    <span>Usuarios</span>
                </a>
            </li>

            <li class="nav-title">Recursos &amp; Extras</li>
            <li class="nav-item">
                <a class="nav-link" href="{{ url('/ComoInstalar.html') }}" target="_blank">
                    <i class="bi bi-file-earmark-richtext me-2"></i>
                    <span>Documentación</span>
                    <span class="badge badge-sm bg-warning text-dark ms-auto">HTML</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="https://hilariplay.com/larastack" target="_blank" rel="noopener noreferrer">
                    <i class="bi bi-box-arrow-up-right me-2"></i>
                    <span>Portafolio LaraStack</span>
                </a>
            </li>
        </ul>
    </aside>

    <!-- Main Container Wrapper -->
    <div class="wrapper" id="mainWrapper">
        <!-- Top Sticky Header -->
        <header class="header header-sticky p-0 mb-4 border-bottom">
            <div class="container-fluid border-bottom px-4 py-2 d-flex align-items-center justify-content-between">
                <!-- Left: Hamburger & Search Box -->
                <div class="d-flex align-items-center gap-3">
                    <button class="header-toggler" type="button" onclick="toggleSidebar()" aria-label="Toggle Sidebar">
                        <i class="bi bi-list fs-4"></i>
                    </button>

                    <!-- Search Box (CoreUI Demo Style) -->
                    <div class="input-group input-group-sm header-search d-none d-md-flex">
                        <span class="input-group-text bg-body-tertiary border-end-0">
                            <i class="bi bi-search text-body-secondary"></i>
                        </span>
                        <input type="text" class="form-control bg-body-tertiary border-start-0 border-end-0" placeholder="Buscar..." aria-label="Search">
                        <span class="input-group-text bg-body-tertiary border-start-0">
                            <kbd class="bg-body text-body-secondary border px-1" style="font-size: 0.65rem;">Ctrl /</kbd>
                        </span>
                    </div>
                </div>

                <!-- Right: Icons, Theme, Profile -->
                <ul class="header-nav d-flex align-items-center gap-2 mb-0 list-unstyled">
                    <!-- Notifications -->
                    <li class="nav-item d-none d-sm-block">
                        <a class="nav-link position-relative" href="javascript:void(0)" title="Notificaciones">
                            <i class="bi bi-bell fs-5"></i>
                            <span class="position-absolute top-1 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
                        </a>
                    </li>

                    <!-- Tasks -->
                    <li class="nav-item d-none d-sm-block">
                        <a class="nav-link" href="javascript:void(0)" title="Tareas">
                            <i class="bi bi-list-task fs-5"></i>
                        </a>
                    </li>

                    <!-- Messages -->
                    <li class="nav-item d-none d-sm-block">
                        <a class="nav-link" href="javascript:void(0)" title="Mensajes">
                            <i class="bi bi-envelope-open fs-5"></i>
                        </a>
                    </li>

                    <div class="vr h-50 mx-2 text-body text-opacity-25 d-none d-sm-block"></div>

                    <!-- Theme Toggle Dropdown -->
                    <li class="nav-item dropdown">
                        <button class="btn btn-link nav-link py-2 px-2 d-flex align-items-center" id="bd-theme" type="button" aria-expanded="false" data-coreui-toggle="dropdown" aria-label="Cambiar tema">
                            <span class="theme-icon-active">
                                <i class="bi bi-sun-fill text-warning"></i>
                            </span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="bd-theme">
                            <li>
                                <button type="button" class="dropdown-item d-flex align-items-center gap-2" data-coreui-theme-value="light">
                                    <i class="bi bi-sun-fill text-warning" data-icon-class="bi bi-sun-fill text-warning"></i>
                                    <span>Claro</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="dropdown-item d-flex align-items-center gap-2" data-coreui-theme-value="dark">
                                    <i class="bi bi-moon-stars-fill text-primary" data-icon-class="bi bi-moon-stars-fill text-primary"></i>
                                    <span>Oscuro</span>
                                </button>
                            </li>
                            <li>
                                <button type="button" class="dropdown-item d-flex align-items-center gap-2 active" data-coreui-theme-value="auto">
                                    <i class="bi bi-circle-half text-info" data-icon-class="bi bi-circle-half text-info"></i>
                                    <span>Sistema (Auto)</span>
                                </button>
                            </li>
                        </ul>
                    </li>

                    <div class="vr h-50 mx-2 text-body text-opacity-25"></div>

                    <!-- User Profile Dropdown -->
                    <li class="nav-item dropdown">
                        <a class="nav-link py-0 pe-0 d-flex align-items-center gap-2" data-coreui-toggle="dropdown" href="#" role="button" aria-expanded="false">
                            <div class="avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-sm" style="width: 36px; height: 36px; font-size: 0.95rem;">
                                {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                            </div>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end pt-0 shadow mt-2" style="min-width: 210px;">
                            <div class="dropdown-header bg-body-tertiary text-body-secondary fw-semibold py-2">
                                <div>{{ auth()->user()->name ?? 'Usuario' }}</div>
                                <small class="text-body-secondary fw-normal">{{ auth()->user()->email ?? '' }}</small>
                            </div>
                            <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="{{ route('dashboard') }}">
                                <i class="bi bi-speedometer2 text-primary"></i>
                                <span>Dashboard</span>
                            </a>
                            <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="{{ route('users.edit', auth()->id()) }}">
                                <i class="bi bi-gear-fill text-success"></i>
                                <span>Mi Perfil</span>
                            </a>
                            <div class="dropdown-divider"></div>
                            <form method="POST" action="{{ route('logout') }}" id="logout-form">
                                @csrf
                                <button type="submit" class="dropdown-item d-flex align-items-center gap-2 py-2 text-danger fw-semibold">
                                    <i class="bi bi-box-arrow-right"></i>
                                    <span>Cerrar Sesión</span>
                                </button>
                            </form>
                        </div>
                    </li>
                </ul>
            </div>

            <!-- Breadcrumbs Sub-bar (CoreUI Demo Style) -->
            <div class="container-fluid px-4 py-2 bg-body-tertiary">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb my-0 fs-9 align-items-center">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard') }}" class="text-decoration-none">Home</a>
                        </li>
                        @yield('breadcrumbs')
                    </ol>
                </nav>
            </div>
        </header>

        <!-- Main Viewport -->
        <main class="body flex-grow-1 px-4 mb-4">
            <div class="container-fluid p-0">
                @yield('content')
            </div>
        </main>

        <!-- Footer -->
        <footer class="footer px-4 py-3 mt-auto d-flex flex-wrap justify-content-between align-items-center gap-2 border-top bg-body">
            <div>
                <a href="https://coreui.io" target="_blank" class="text-decoration-none fw-semibold">CoreUI</a> &copy; {{ date('Y') }} creativeLabs.
            </div>
            <div class="ms-auto text-body-secondary small">
                Starter Kit &bull; <a href="https://hilariplay.com/larastack" target="_blank" rel="noopener noreferrer" class="text-decoration-none fw-semibold">hilariplay.com/larastack</a>
            </div>
        </footer>
    </div>

    <!-- Scripts -->
    <script src="{{ asset('assets/js/coreui.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/sweetalert2/sweetalert2.all.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/chartjs/chart.umd.min.js') }}"></script>

    <!-- Sidebar Robust Toggle Script -->
    <script>
        function toggleSidebar() {
            const sidebar = document.querySelector('#sidebar');
            const icon = document.querySelector('#sidebarTogglerIcon');
            if (!sidebar) return;

            if (window.innerWidth >= 992) {
                sidebar.classList.toggle('hide');
                if (icon) {
                    icon.classList.toggle('bi-chevron-bar-right');
                    icon.classList.toggle('bi-chevron-bar-left');
                }
            } else {
                sidebar.classList.toggle('show');
            }
        }

        document.addEventListener('click', function(e) {
            const sidebar = document.querySelector('#sidebar');
            const toggler = e.target.closest('.header-toggler');
            if (window.innerWidth < 992 && sidebar && sidebar.classList.contains('show')) {
                if (!sidebar.contains(e.target) && !toggler) {
                    sidebar.classList.remove('show');
                }
            }
        });
    </script>

    <!-- SweetAlert2 Centered Alerts Handler -->
    <script>
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: @json(session('success')),
                confirmButtonColor: '#0d6efd',
                confirmButtonText: 'Aceptar',
                timer: 3500,
                timerProgressBar: true
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: @json(session('error')),
                confirmButtonColor: '#dc3545',
                confirmButtonText: 'Aceptar'
            });
        @endif

        @if(session('info'))
            Swal.fire({
                icon: 'info',
                title: 'Información',
                text: @json(session('info')),
                confirmButtonColor: '#0d6efd',
                confirmButtonText: 'Aceptar',
                timer: 3500,
                timerProgressBar: true
            });
        @endif

        @if(session('warning'))
            Swal.fire({
                icon: 'warning',
                title: 'Atención',
                text: @json(session('warning')),
                confirmButtonColor: '#ffc107',
                confirmButtonText: 'Entendido'
            });
        @endif

        @if(session('status'))
            Swal.fire({
                icon: 'info',
                title: 'Información',
                text: @json(session('status')),
                confirmButtonColor: '#0d6efd',
                confirmButtonText: 'Aceptar',
                timer: 3500,
                timerProgressBar: true
            });
        @endif

        // Global SweetAlert2 Confirmation for DELETE Forms
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.form-delete-confirm').forEach(function(form) {
                form.addEventListener('submit', function (e) {
                    e.preventDefault();
                    const userName = form.getAttribute('data-user-name') || 'este elemento';
                    
                    Swal.fire({
                        title: '¿Confirmar eliminación?',
                        html: `¿Estás seguro de que deseas eliminar a <b>${userName}</b>?<br><small class="text-body-secondary">Esta operación no se puede revertir.</small>`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        confirmButtonText: '<i class="bi bi-trash-fill me-1"></i> Sí, eliminar',
                        cancelButtonText: '<i class="bi bi-x-circle me-1"></i> Cancelar',
                        reverseButtons: true,
                        focusCancel: true
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>

    @stack('scripts')
</body>
</html>
