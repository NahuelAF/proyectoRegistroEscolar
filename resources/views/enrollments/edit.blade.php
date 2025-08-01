<!DOCTYPE html>
<html>
<head>
    <title>Editar Inscripción</title>
</head>
<body>
    <h1>Editar Inscripción</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('enrollments.update', $enrollment->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Alumno:</label><br>
        <select name="student_id">
            @foreach($students as $student)
                <option value="{{ $student->id }}" {{ (old('student_id', $enrollment->student_id) == $student->id) ? 'selected' : '' }}>
                    {{ $student->nombre }} {{ $student->apellido }}
                </option>
            @endforeach
        </select><br><br>

        <label>Materia:</label><br>
        <select name="subject_id">
            @foreach($subjects as $subject)
                <option value="{{ $subject->id }}" {{ (old('subject_id', $enrollment->subject_id) == $subject->id) ? 'selected' : '' }}>
                    {{ $subject->nombre }}
                </option>
            @endforeach
        </select><br><br>

        <label>Año Lectivo:</label><br>
        <input type="number" name="anio" value="{{ old('anio', $enrollment->anio) }}" min="1900" max="{{ date('Y') + 1 }}"><br><br>

        <button type="submit">Actualizar</button>
    </form>

    <br>
    <a href="{{ route('enrollments.index') }}">Volver al listado</a>
</body>
</html>
