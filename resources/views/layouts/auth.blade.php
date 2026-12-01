<!DOCTYPE html>
<html lang="es" data-coreui-theme="light" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Autenticación') | {{ config('app.name', 'CoreUI Starter Kit') }}</title>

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
</head>
<body class="bg-body-tertiary min-vh-100 d-flex flex-column justify-content-between">
    <!-- Navbar / Top Bar with Theme Switcher -->
    <header class="py-3 px-4">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <a href="{{ url('/') }}" class="text-decoration-none d-flex align-items-center gap-2 text-body">
                <svg role="img" aria-label="CoreUI Logo Full" width="115" height="30" viewBox="0 0 312 115" style="height: 28px; width: auto; color: var(--cui-primary, #5856d6);">
                    <g fill="currentColor">
                        <path fill="currentColor" d="M96 24.124 57 1.608a12 12 0 0 0-12 0L6 24.124a12.034 12.034 0 0 0-6 10.393V79.55a12.033 12.033 0 0 0 6 10.392l39 22.517a12 12 0 0 0 12 0l39-22.517a12.033 12.033 0 0 0 6-10.392V34.517a12.034 12.034 0 0 0-6-10.393ZM94 79.55a4 4 0 0 1-2 3.464l-39 22.517a4 4 0 0 1-4 0L10 83.014a4 4 0 0 1-2-3.464V34.517a4 4 0 0 1 2-3.464L49 8.536a4 4 0 0 1 4 0l39 22.517a4 4 0 0 1 2 3.464V79.55Z"/>
                        <path fill="currentColor" d="M74.022 70.071h-2.866a4 4 0 0 0-1.925.494L51.95 80.05 32 68.531V45.554l19.95-11.519 17.29 9.455a4 4 0 0 0 1.919.49h2.863a2 2 0 0 0 2-2v-2.71a2 2 0 0 0-1.04-1.756L55.793 27.02a8.04 8.04 0 0 0-7.843.09L28 38.626a8.025 8.025 0 0 0-4 6.929V68.53a8 8 0 0 0 4 6.928l19.95 11.519a8.043 8.043 0 0 0 7.843.088l19.19-10.532a2 2 0 0 0 1.038-1.753v-2.71a2 2 0 0 0-2-2Z"/>
                        <g transform="translate(118 33)" fill="currentColor">
                            <path fill="currentColor" d="M50.745.428c-8.28.01-14.99 6.72-15 15v17.277c0 8.285 6.715 15 15 15 8.284 0 15-6.715 15-15V15.428c-.01-8.28-6.72-14.99-15-15Zm7 32.277a7 7 0 0 1-14 0V15.428a7 7 0 0 1 14 0v17.277ZM14.079 8.488a7.01 7.01 0 0 1 7.868 6.075.99.99 0 0 0 .984.865h6.03a1.01 1.01 0 0 0 1-1.097C29.354 6.206 22.38.046 14.243.447 6.161 1-.086 7.762 0 15.864V32.27c-.087 8.101 6.161 14.864 14.244 15.416 8.137.401 15.11-5.759 15.716-13.883a1.01 1.01 0 0 0-.999-1.098h-6.03a.99.99 0 0 0-.985.865 7.01 7.01 0 0 1-7.868 6.076A7.164 7.164 0 0 1 8 32.461V15.672a7.164 7.164 0 0 1 6.079-7.184ZM96.922 27.994a12.158 12.158 0 0 0 7.184-11.077v-3.7c0-6.71-5.44-12.15-12.149-12.15H75a1 1 0 0 0-1 1v44a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1v-17h6.621l7.916 17.413a1 1 0 0 0 .91.587h6.591a1 1 0 0 0 .91-1.414l-8.026-17.659Zm-.816-11.077a4.154 4.154 0 0 1-4.148 4.15h-9.852v-12h9.852a4.154 4.154 0 0 1 4.148 4.15v3.7ZM139 1.067h-26a1 1 0 0 0-1 1v44a1 1 0 0 0 1 1h26a1 1 0 0 0 1-1v-6a1 1 0 0 0-1-1h-19v-12h13a1 1 0 0 0 1-1v-6a1 1 0 0 0-1-1h-13v-10h19a1 1 0 0 0 1-1v-6a1 1 0 0 0-1-1ZM177 1.067h-6a1 1 0 0 0-1 1v22.647a7.007 7.007 0 1 1-14 0V2.067a1 1 0 0 0-1-1h-6a1 1 0 0 0-1 1v22.647a15.003 15.003 0 1 0 30 0V2.067a1 1 0 0 0-1-1Z"/>
                            <rect fill="currentColor" width="8" height="38" x="186" y="1.067" rx="1"/>
                        </g>
                    </g>
                </svg>
            </a>

            <!-- Theme Selector -->
            <div class="dropdown">
                <button class="btn btn-outline-secondary btn-sm dropdown-toggle d-flex align-items-center gap-1" id="bd-theme" type="button" aria-expanded="false" data-coreui-toggle="dropdown">
                    <span class="theme-icon-active me-1">
                        <i class="bi bi-circle-half"></i>
                    </span>
                    <span class="d-none d-sm-inline" id="bd-theme-text">Tema</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow-sm" aria-labelledby="bd-theme-text">
                    <li>
                        <button type="button" class="dropdown-item d-flex align-items-center" data-coreui-theme-value="light">
                            <i class="bi bi-sun-fill me-2 text-warning" data-icon-class="bi bi-sun-fill text-warning"></i>
                            <span>Claro</span>
                        </button>
                    </li>
                    <li>
                        <button type="button" class="dropdown-item d-flex align-items-center" data-coreui-theme-value="dark">
                            <i class="bi bi-moon-stars-fill me-2 text-primary" data-icon-class="bi bi-moon-stars-fill text-primary"></i>
                            <span>Oscuro</span>
                        </button>
                    </li>
                    <li>
                        <button type="button" class="dropdown-item d-flex align-items-center active" data-coreui-theme-value="auto">
                            <i class="bi bi-circle-half me-2 text-info" data-icon-class="bi bi-circle-half text-info"></i>
                            <span>Sistema (Auto)</span>
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </header>

    <!-- Main Content Centered -->
    <main class="container py-4 my-auto">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-10 col-md-8 col-lg-6 col-xl-5">
                @yield('content')
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="py-3 px-4 text-center text-body-secondary fs-9">
        <div>
            <span>{{ config('app.name', 'CoreUI Starter Kit') }} &copy; {{ date('Y') }}</span> &bull; 
            <a href="https://hilariplay.com/larastack" target="_blank" rel="noopener noreferrer" class="text-decoration-none">
                hilariplay.com/larastack
            </a>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="{{ asset('assets/js/coreui.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/sweetalert2/sweetalert2.all.min.js') }}"></script>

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
    </script>
</body>
</html>
