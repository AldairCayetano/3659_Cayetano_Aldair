
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('titulo') | TechStore</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>

    <nav class="navbar navbar-dark barra-principal">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">
                TechStore S.A.C.
            </a>

            @auth
                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button class="btn btn-outline-light">
                        Cerrar sesión
                    </button>
                </form>
            @endauth
        </div>
    </nav>

    <main class="container py-5">
        @yield('contenido')
    </main>

    <footer class="text-center py-3">
        TechStore S.A.C. | Sistema de Inventario
    </footer>

</body>
</html>
