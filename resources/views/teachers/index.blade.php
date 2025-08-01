<!DOCTYPE html>
<html>
<head>
    <title>Docentes</title>
</head>
<body>
    <h1>Lista de Docentes</h1>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <a href="{{ route('teachers.create') }}">Crear nuevo docente</a>

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>DNI</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Especialidad</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($teachers as $teacher)
            <tr>
                <td>{{ $teacher->id }}</td>
                <td>{{ $teacher->dni }}</td>
                <td>{{ $teacher->nombre }}</td>
                <td>{{ $teacher->apellido }}</td>
                <td>{{ $teacher->especialidad }}</td>
                <td>
                    <a href="{{ route('teachers.edit', $teacher->id) }}">Editar</a> |
                    <form action="{{ route('teachers.destroy', $teacher->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('¿Estás seguro?')" type="submit">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
