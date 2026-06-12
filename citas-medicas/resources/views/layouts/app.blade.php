<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistema de Citas Médicas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-..." crossorigin="anonymous">
    <style>
        body { min-height: 100vh; }
        .sidebar { min-height: 100vh; }
        .sidebar .nav-link.active { background: #0d6efd; color: #fff; }
    </style>
</head>
<body>
<div class="d-flex">
    <nav class="sidebar bg-light border-end p-3">
        <a href="{{ route('dashboard') }}" class="d-flex align-items-center mb-3 text-decoration-none">
            <span class="fs-4">Citas Médicas</span>
        </a>
        <ul class="nav nav-pills flex-column gap-1">
            @auth
                @if(auth()->user()->role === 'admin')
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('medicos.*') ? 'active' : '' }}" href="{{ route('medicos.index') }}">Médicos</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('pacientes.*') ? 'active' : '' }}" href="{{ route('pacientes.index') }}">Pacientes</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('especialidades.*') ? 'active' : '' }}" href="{{ route('especialidades.index') }}">Especialidades</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('citas.*') ? 'active' : '' }}" href="{{ route('citas.index') }}">Citas</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('historiales.*') ? 'active' : '' }}" href="{{ route('historiales.index') }}">Historial Clínico</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('recetas.*') ? 'active' : '' }}" href="{{ route('recetas.index') }}">Recetas</a></li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('facturas.*') ? 'active' : '' }}" href="{{ route('facturas.index') }}">Facturación</a></li>
                @elseif(auth()->user()->role === 'medico')
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('medico.dashboard') ? 'active' : '' }}" href="{{ route('medico.dashboard') }}">Mi panel médico</a></li>
                @elseif(auth()->user()->role === 'paciente')
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('paciente.dashboard') ? 'active' : '' }}" href="{{ route('paciente.dashboard') }}">Mi panel paciente</a></li>
                @endif
                <li class="nav-item mt-3">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-danger w-100">Cerrar sesión</button>
                    </form>
                </li>
            @else
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Ingresar</a></li>
            @endauth
        </ul>
    </nav>
    <div class="flex-grow-1 p-4">
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm rounded mb-4">
            <div class="container-fluid">
                <span class="navbar-brand mb-0 h1">Sistema de Citas Médicas</span>
                @auth
                    <div class="d-flex align-items-center">
                        <span class="me-3">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
                    </div>
                @endauth
            </div>
        </nav>
        <div class="container-fluid">
            @include('partials.alerts')
            @yield('content')
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-..." crossorigin="anonymous"></script>
</body>
</html>
