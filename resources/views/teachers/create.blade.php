<!DOCTYPE html>
<html>
<head>
    <title>Crear Docente</title>
</head>
<body>
    <h1>Crear Nuevo Docente</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('teachers.store') }}" method="POST">
        @csrf
        <label>DNI:</label><br>
        <input type="text" name="dni" value="{{ old('dni') }}"><br><br>

        <label>Nombre:</label><br>
        <input type="text" name="nombre" value="{{ old('nombre') }}"><br><br>

        <label>Apellido:</label><br>
        <input type="text" name="apellido" value="{{ old('apellido') }}"><br><br>

        <label>Especialidad:</label><br>
        <input type="text" name="especialidad" value="{{ old('especialidad') }}"><br><br>

        <button type="submit">Guardar</button>
    </form>

    <br>
    <a href="{{ route('teachers.index') }}">Volver al listado</a>
</body>
</html>
