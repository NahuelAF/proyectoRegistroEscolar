<!DOCTYPE html>
<html>
<head>
    <title>Listado de Asistencias</title>
</head>
<body>
    <h1>Listado de Asistencias</h1>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    {{-- Solo docentes o admin pueden registrar asistencias --}}
    @if(Auth::user()->role !== 'estudiante')
        <a href="{{ route('attendances.create') }}">Registrar Nueva Asistencia</a>
    @endif

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Alumno</th>
                <th>Materia</th>
                <th>Fecha</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($attendances as $attendance)
            <tr>
                <td>{{ $attendance->id }}</td>
                <td>{{ $attendance->student->nombre }} {{ $attendance->student->apellido }}</td>
                <td>{{ $attendance->subject->nombre }}</td>
                <td>{{ $attendance->fecha }}</td>
                <td>{{ ucfirst($attendance->estado) }}</td>
                <td>
                    {{-- Todos pueden ver --}}
                    <a href="{{ route('attendances.show', $attendance->id) }}">Ver</a>

                    {{-- Solo docentes/admin pueden editar/eliminar --}}
                    @if(Auth::user()->role !== 'estudiante')
                        | <a href="{{ route('attendances.edit', $attendance->id) }}">Editar</a>
                        | <form action="{{ route('attendances.destroy', $attendance->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('¿Eliminar asistencia?')" type="submit">Eliminar</button>
                          </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
