<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo') · Tienda de ropa</title>
    <link rel="icon" href="data:,">
    <link rel="stylesheet" href="{{ asset('bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('estilo.css') }}">
</head>
<body>
    <nav class="navbar navbar-dark barra">
        <div class="container-fluid">
            <div class="d-flex align-items-center gap-2">
                @auth
                    <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#menu" aria-controls="menu" aria-label="Abrir el menú">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                @endauth
                <a class="navbar-brand fw-semibold" href="{{ route('inicio') }}">Tienda de ropa</a>
            </div>
            @auth
                <div class="d-flex align-items-center gap-3 text-white">
                    <span class="d-none d-sm-inline">{{ auth()->user()->name }} · {{ \App\Models\User::TIPOS[auth()->user()->type_user] ?? '' }}</span>
                    <form method="POST" action="{{ route('salir') }}">
                        @csrf
                        <button class="btn btn-sm btn-outline-light">Salir</button>
                    </form>
                </div>
            @endauth
        </div>
    </nav>

    @guest
        <main class="container py-5">@yield('contenido')</main>
    @else
        <div class="d-lg-flex">
            <div class="menu offcanvas-lg offcanvas-start" tabindex="-1" id="menu" aria-label="Menú">
                <div class="offcanvas-header">
                    <strong>Menú</strong>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas" data-bs-target="#menu" aria-label="Cerrar"></button>
                </div>
                <nav class="nav flex-column py-lg-3">
                    @php
                        $menu = ['inicio' => 'Inicio', 'ordenes.index' => 'Órdenes de compra', 'clientes.index' => 'Clientes', 'articulos.index' => 'Artículos', 'inventario.index' => 'Inventario', 'materiales.index' => 'Materiales', 'servicios.index' => 'Servicios', 'empleados.index' => 'Empleados'];
                        if (auth()->user()->esAdmin()) $menu['usuarios.index'] = 'Usuarios';
                    @endphp
                    @foreach ($menu as $ruta => $texto)
                        @php $activa = request()->routeIs($ruta, str_replace('.index', '.*', $ruta)); @endphp
                        <a @class(['nav-link', 'active' => $activa]) @if ($activa) aria-current="page" @endif href="{{ route($ruta) }}">{{ $texto }}</a>
                    @endforeach
                </nav>
            </div>
            <main class="contenido flex-grow-1 p-3 p-lg-4">
                @foreach (['estado' => 'success', 'error' => 'danger'] as $clave => $color)
                    @if (session($clave))
                        <div class="alert alert-{{ $color }}" role="alert">{{ session($clave) }}</div>
                    @endif
                @endforeach
                @yield('contenido')
            </main>
        </div>
    @endguest

    <script src="{{ asset('bootstrap/bootstrap.bundle.min.js') }}"></script>
    @stack('scripts')
</body>
</html>
