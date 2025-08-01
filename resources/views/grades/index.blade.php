<!DOCTYPE html>
<html>
<head>
    <title>Listado de Notas</title>
</head>
<body>
    <h1>Listado de Notas</h1>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if(auth()->user()->role !== 'estudiante')
        <a href="{{ route('grades.create') }}">Nueva Nota</a>
    @endif

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Alumno</th>
                <th>Materia</th>
                <th>Docente</th>
                <th>Nota</th>
                <th>Trimestre</th>
                <th>Comentario</th>
                @if(auth()->user()->role !== 'estudiante')
                    <th>Acciones</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach($grades as $grade)
                @if(auth()->user()->role !== 'estudiante' || $grade->student->user_id === auth()->id())
                    <tr>
                        <td>{{ $grade->id }}</td>
                        <td>{{ $grade->student->nombre }} {{ $grade->student->apellido }}</td>
                        <td>{{ $grade->subject->nombre }}</td>
                        <td>{{ $grade->teacher->nombre }} {{ $grade->teacher->apellido }}</td>
                        <td>{{ $grade->nota }}</td>
                        <td>{{ $grade->trimestre }}</td>
                        <td>{{ $grade->comentario }}</td>
                        @if(auth()->user()->role !== 'estudiante')
                            <td>
                                <a href="{{ route('grades.show', $grade->id) }}">Ver</a> |
                                <a href="{{ route('grades.edit', $grade->id) }}">Editar</a> |
                                <form action="{{ route('grades.destroy', $grade->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button onclick="return confirm('¿Eliminar nota?')" type="submit">Eliminar</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @endif
            @endforeach
        </tbody>
    </table>
</body>
</html>
