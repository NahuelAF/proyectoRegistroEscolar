<!DOCTYPE html>
<html>
<head>
    <title>Detalle de Materia</title>
</head>
<body>
    <h1>Detalle de Materia</h1>

    <p><strong>ID:</strong> {{ $subject->id }}</p>
    <p><strong>Nombre:</strong> {{ $subject->nombre }}</p>
    <p><strong>Descripción:</strong> {{ $subject->descripcion }}</p>

    <a href="{{ route('subjects.index') }}">Volver al listado</a>
</body>
</html>
