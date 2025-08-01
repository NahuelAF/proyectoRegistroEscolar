<!DOCTYPE html>
<html>
<head>
    <title>Detalle del Docente</title>
</head>
<body>
    <h1>Detalle del Docente</h1>

    <p><strong>ID:</strong> {{ $teacher->id }}</p>
    <p><strong>DNI:</strong> {{ $teacher->dni }}</p>
    <p><strong>Nombre:</strong> {{ $teacher->nombre }}</p>
    <p><strong>Apellido:</strong> {{ $teacher->apellido }}</p>
    <p><strong>Especialidad:</strong> {{ $teacher->especialidad }}</p>

    <a href="{{ route('teachers.index') }}">Volver al listado</a>
</body>
</html>
