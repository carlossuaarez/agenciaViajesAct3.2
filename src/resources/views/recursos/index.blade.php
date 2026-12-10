<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Listado de Recursos</title>
</head>
<body>
    <h1>Listado de Recursos</h1>

    @if ($recursos->isEmpty())
        <p>No hay recursos disponibles.</p>
    @else
        <ul>
            @foreach ($recursos as $recurso)
                <li>
                    <strong>{{ $recurso->titulo }}</strong> - {{ $recurso->descripcion }}
                    <br>
                    <small>Usuario: {{ $recurso->user->name }}</small>
                </li>
            @endforeach
        </ul>
    @endif
</body>
</html>
