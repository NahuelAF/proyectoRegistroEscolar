<!DOCTYPE html>
<html>
<head>
    <title>Inscripciones</title>
</head>
<body>
    <h1>Listado de Inscripciones</h1>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <a href="{{ route('enrollments.create') }}">Nueva inscripción</a>

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Alumno</th>
                <th>Materia</th>
                <th>Año Lectivo</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($enrollments as $enrollment)
            <tr>
                <td>{{ $enrollment->id }}</td>
                <td>{{ $enrollment->student->nombre }} {{ $enrollment->student->apellido }}</td>
                <td>{{ $enrollment->subject->nombre }}</td>
                <td>{{ $enrollment->anio }}</td>
                <td>
                    <a href="{{ route('enrollments.show', $enrollment->id) }}">Ver</a> |
                    <a href="{{ route('enrollments.edit', $enrollment->id) }}">Editar</a> |
                    <form action="{{ route('enrollments.destroy', $enrollment->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('¿Eliminar inscripción?')" type="submit">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
