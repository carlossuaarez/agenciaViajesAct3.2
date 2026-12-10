<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios con Recursos</title>
</head>
<body>
    <h1>Usuarios y sus Recursos</h1>

    @foreach ($usuarios as $usuario)
        <h2>{{ $usuario->name }}</h2>
        @if ($usuario->recursos->isEmpty())
            <p>Este usuario no tiene recursos.</p>
        @else
            <ul>
                @foreach ($usuario->recursos as $recurso)
                    <li>{{ $recurso->titulo }} - {{ $recurso->descripcion }}</li>
                @endforeach
            </ul>
        @endif
    @endforeach
</body>
</html>