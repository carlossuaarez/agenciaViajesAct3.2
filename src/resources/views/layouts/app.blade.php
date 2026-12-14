<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Gestión de Notas')</title>
</head>
<body>
    <header>
        <h1>Gestión de Notas</h1>
        <nav>
            <a href="{{ route('note.index') }}">Listado de Notas</a> |
            <a href="{{ route('note.create') }}">Crear Nota</a>
        </nav>
        <hr>
    </header>

    <main>
        @yield('content')
    </main>
</body>
</html>