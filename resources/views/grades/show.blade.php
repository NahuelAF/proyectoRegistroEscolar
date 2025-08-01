<!DOCTYPE html>
<html>
<head>
    <title>Detalle Nota</title>
</head>
<body>
    <h1>Detalle de la Nota</h1>

    <p><strong>ID:</strong> {{ $grade->id }}</p>
    <p><strong>Alumno:</strong> {{ $grade->student->nombre }} {{ $grade->student->apellido }}</p>
    <p><strong>Materia:</strong> {{ $grade->subject->nombre }}</p>
    <p><strong>Docente:</strong> {{ $grade->teacher->nombre }} {{ $grade->teacher->apellido }}</p>
    <p><strong>Nota:</strong> {{ $grade->nota }}</p>
    <p><strong>Trimestre:</strong> {{ $grade->trimestre }}</p>
    <p><strong>Comentario:</strong> {{ $grade->comentario }}</p>

    <a href="{{ route('grades.index') }}">Volver al listado</a>
</body>
</html>
