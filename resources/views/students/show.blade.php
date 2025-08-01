<!DOCTYPE html>
<html>
<head>
    <title>Detalle del Alumno</title>
</head>
<body>
    <h1>Detalle del Alumno</h1>

    <p><strong>ID:</strong> {{ $student->id }}</p>
    <p><strong>DNI:</strong> {{ $student->dni }}</p>
    <p><strong>Nombre:</strong> {{ $student->nombre }}</p>
    <p><strong>Apellido:</strong> {{ $student->apellido }}</p>
    <p><strong>Fecha de nacimiento:</strong> {{ $student->fecha_nacimiento }}</p>

    <a href="{{ route('students.index') }}">Volver al listado</a>
</body>
</html>
