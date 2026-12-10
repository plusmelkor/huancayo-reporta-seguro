<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titulo', 'Inicio') · Huancayo Reporta Seguro</title>

    {{-- Bootstrap 5 (licencia MIT) para el diseño responsive --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" crossorigin="anonymous">
    <style>
        body { background: #f6f7f9; }
        .navbar-brand span { color: #ffc107; }
        .mapa { height: 70vh; min-height: 360px; border-radius: .5rem; }
        .mapa-formulario { height: 320px; border-radius: .5rem; }
        .leyenda-color { display: inline-block; width: .8rem; height: .8rem; border-radius: 50%; margin-right: .35rem; vertical-align: middle; }
    </style>
    @stack('estilos')
</head>
<body class="d-flex flex-column min-vh-100">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="{{ route('inicio') }}">Huancayo Reporta <span>Seguro</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"
                aria-controls="menu" aria-expanded="false" aria-label="Abrir menú">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link @if(request()->routeIs('mapa')) active @endif" href="{{ route('mapa') }}">Mapa</a></li>
                <li class="nav-item"><a class="nav-link @if(request()->routeIs('estadisticas')) active @endif" href="{{ route('estadisticas') }}">Estadísticas</a></li>
                <li class="nav-item"><a class="nav-link @if(request()->routeIs('denunciar')) active @endif" href="{{ route('denunciar') }}">Cómo denunciar</a></li>
                @auth
                    <li class="nav-item"><a class="nav-link @if(request()->routeIs('reportes.*')) active @endif" href="{{ route('reportes.index') }}">Mis reportes</a></li>
                    @if(auth()->user()->esModerador())
                        <li class="nav-item"><a class="nav-link @if(request()->routeIs('moderacion.*')) active @endif" href="{{ route('moderacion.index') }}">Moderación</a></li>
                    @endif
                    @if(auth()->user()->esAdmin())
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle @if(request()->routeIs('admin.*')) active @endif" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Administración</a>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="{{ route('admin.categorias.index') }}">Categorías</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.distritos.index') }}">Distritos</a></li>
                                <li><a class="dropdown-item" href="{{ route('admin.usuarios.index') }}">Usuarios</a></li>
                            </ul>
                        </li>
                    @endif
                @endauth
            </ul>

            <ul class="navbar-nav">
                @auth
                    <li class="nav-item me-lg-2 my-2 my-lg-0">
                        <a class="btn btn-warning btn-sm" href="{{ route('reportes.create') }}">+ Reportar</a>
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-link nav-link">Salir ({{ auth()->user()->name }})</button>
                        </form>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Ingresar</a></li>
                    <li class="nav-item"><a class="btn btn-warning btn-sm ms-lg-2" href="{{ route('registro') }}">Crear cuenta</a></li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main class="container py-4 flex-grow-1">
    @include('partials.alertas')
    @yield('contenido')
</main>

<footer class="bg-white border-top py-3 small text-muted">
    <div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
        <span>Proyecto académico · Programación Web · Universidad Continental · Huancayo, 2026</span>
        <span>
            Emergencias PNP: <strong>105</strong> ·
            <a href="{{ route('privacidad') }}">Privacidad</a> ·
            Esta plataforma no reemplaza la denuncia policial.
        </span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
@stack('scripts')
</body>
</html>
