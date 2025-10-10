<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Sistema Judicial') }}</title>

    <!-- CSS de la app y Bootstrap Icons -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- CSS DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

    <style>
        /* FONDO LOGIN */
        body.login-page {
            background: linear-gradient(135deg, #1a1f71, #007bff);
        }

        /* LOGIN WRAPPER */
        .login-wrapper {
            display: flex;
            background: #ffffff;
            width: 900px;
            max-width: 95%;
            height: 500px;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 12px 35px rgba(0,0,0,0.25);
            margin: 50px auto;
        }

        .login-left {
            flex: 1;
            background: linear-gradient(135deg, #004b8d, #007bff);
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white;
            padding: 2rem;
        }

        .login-left .login-logo {
            width: 180px;
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.3);
            margin-bottom: 1.5rem;
        }

        .login-right {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 2.5rem;
        }

        /* BOTONES Y FORMULARIOS */
        .btn-primary {
            background-color: #004b8d;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            padding: 0.65rem;
        }
        .btn-primary:hover {
            background-color: #00386b;
        }

        /* MÓDULOS / DASHBOARD */
        .main-container {
            padding: 2rem 1rem;
            max-width: 1200px;
            margin: 0 auto;
        }

        .hover-scale {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            border-radius: 12px;
        }
        .hover-scale:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body class="{{ request()->routeIs('login') ? 'login-page' : '' }}">
    @auth
    <!-- MENÚ DASHBOARD -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="{{ route('home') }}">SISTEMA JUDICIAL</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMenu"
                aria-controls="navbarMenu" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarMenu">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link active" href="{{ route('home') }}">Inicio</a></li>
                    @if(Auth::user()->role == 'admin')
                        <li class="nav-item"><a class="nav-link" href="{{ route('users.index') }}">Usuarios</a></li>
                    @endif
                    <li class="nav-item"><a class="nav-link" href="{{ route('expedientes.index') }}">Expedientes</a></li>
                    <li class="nav-item dropdown ms-3">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" 
                           data-bs-toggle="dropdown" aria-expanded="false">
                           {{ Auth::user()->nombre }} {{ Auth::user()->apellido_pat }} {{ Auth::user()->apellido_mat }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li>
                                <a class="dropdown-item" href="{{ route('logout') }}"
                                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                   Cerrar sesión
                                </a>
                            </li>
                        </ul>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                            @csrf
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
    @endauth

    <div class="{{ auth()->check() ? 'main-container' : '' }}">
        @yield('content')
    </div>

    <!-- JS de la app y Bootstrap -->
    <script src="{{ asset('js/app.js') }}"></script>

    <!-- jQuery necesario para DataTables -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

    <!-- JS DataTables -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

    @yield('scripts')
</body>
</html>
