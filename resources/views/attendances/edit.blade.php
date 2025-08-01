<!DOCTYPE html>
<html>
<head>
    <title>Editar Asistencia</title>
</head>
<body>
    <h1>Editar Asistencia</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('attendances.update', $attendance->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Alumno:</label><br>
        <select name="student_id">
            @foreach($students as $student)
                <option value="{{ $student->id }}" {{ (old('student_id', $attendance->student_id) == $student->id) ? 'selected' : '' }}>
                    {{ $student->nombre }} {{ $student->apellido }}
                </option>
            @endforeach
        </select><br><br>

        <label>Materia:</label><br>
        <select name="subject_id">
            @foreach($subjects as $subject)
                <option value="{{ $subject->id }}" {{ (old('subject_id', $attendance->subject_id) == $subject->id) ? 'selected' : '' }}>
                    {{ $subject->nombre }}
                </option>
            @endforeach
        </select><br><br>

        <label>Fecha:</label><br>
        <input type="date" name="fecha" value="{{ old('fecha', $attendance->fecha) }}"><br><br>

        <label>Estado:</label><br>
        <select name="estado">
            <option value="presente" {{ (old('estado', $attendance->estado) == 'presente') ? 'selected' : '' }}>Presente</option>
            <option value="ausente" {{ (old('estado', $attendance->estado) == 'ausente') ? 'selected' : '' }}>Ausente</option>
            <option value="justificado" {{ (old('estado', $attendance->estado) == 'justificado') ? 'selected' : '' }}>Justificado</option>
        </select><br><br>

        <button type="submit">Actualizar</button>
    </form>

    <br>
    <a href="{{ route('attendances.index') }}">Volver al listado</a>
</body>
</html>
