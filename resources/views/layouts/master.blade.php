<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Articles App</title>
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
</head>
<body>
    @section('nav')
        <nav class="navbar">
            <div class="navbar-left">
                <a href="{{ route('articles.index') }}" class="nav-link">Artículos</a>
                @auth
                    <a href="{{ route('articles.create') }}" class="nav-link">Crear Artículo</a>
                @endauth
            </div>
            <div class="navbar-right">
                @auth
                    <span class="user-greeting">Hola, {{ Auth::user()->username }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="inline-form">
                        @csrf
                        <button type="submit" class="btn btn-danger">
                            Cerrar Sesión
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">Iniciar Sesión</a>
                    <a href="{{ route('register') }}" class="btn btn-secondary">Registrarse</a>
                @endauth
            </div>
        </nav>
    @show

    <div class="container">
        @yield('content')
    </div>
</body>
</html>