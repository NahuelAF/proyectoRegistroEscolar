<!DOCTYPE html>
<html>
<head>
    <title>Editar Docente</title>
</head>
<body>
    <h1>Editar Docente</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('teachers.update', $teacher->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>DNI:</label><br>
        <input type="text" name="dni" value="{{ old('dni', $teacher->dni) }}"><br><br>

        <label>Nombre:</label><br>
        <input type="text" name="nombre" value="{{ old('nombre', $teacher->nombre) }}"><br><br>

        <label>Apellido:</label><br>
        <input type="text" name="apellido" value="{{ old('apellido', $teacher->apellido) }}"><br><br>

        <label>Especialidad:</label><br>
        <input type="text" name="especialidad" value="{{ old('especialidad', $teacher->especialidad) }}"><br><br>

        <button type="submit">Actualizar</button>
    </form>

    <br>
    <a href="{{ route('teachers.index') }}">Volver al listado</a>
</body>
</html>
