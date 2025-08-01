<!DOCTYPE html>
<html>
<head>
    <title>Detalle de Asistencia</title>
</head>
<body>
    <h1>Detalle de la Asistencia</h1>

    <p><strong>ID:</strong> {{ $attendance->id }}</p>
    <p><strong>Alumno:</strong> {{ $attendance->student->nombre }} {{ $attendance->student->apellido }}</p>
    <p><strong>Materia:</strong> {{ $attendance->subject->nombre }}</p>
    <p><strong>Fecha:</strong> {{ $attendance->fecha }}</p>
    <p><strong>Estado:</strong> {{ ucfirst($attendance->estado) }}</p>

    <a href="{{ route('attendances.index') }}">Volver al listado</a>
</body>
</html>
