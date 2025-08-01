<!DOCTYPE html>
<html>
<head>
    <title>Detalle Inscripción</title>
</head>
<body>
    <h1>Detalle de la Inscripción</h1>

    <p><strong>ID:</strong> {{ $enrollment->id }}</p>
    <p><strong>Alumno:</strong> {{ $enrollment->student->nombre }} {{ $enrollment->student->apellido }}</p>
    <p><strong>Materia:</strong> {{ $enrollment->subject->nombre }}</p>
    <p><strong>Año Lectivo:</strong> {{ $enrollment->anio }}</p>

    <a href="{{ route('enrollments.index') }}">Volver al listado</a>
</body>
</html>
