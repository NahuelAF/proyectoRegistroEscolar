<!DOCTYPE html>
<html>
<head>
    <title>Editar Nota</title>
</head>
<body>
    <h1>Editar Nota</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('grades.update', $grade->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Alumno:</label><br>
        <select name="student_id">
            @foreach($students as $student)
                <option value="{{ $student->id }}" {{ (old('student_id', $grade->student_id) == $student->id) ? 'selected' : '' }}>
                    {{ $student->nombre }} {{ $student->apellido }}
                </option>
            @endforeach
        </select><br><br>

        <label>Materia:</label><br>
        <select name="subject_id">
            @foreach($subjects as $subject)
                <option value="{{ $subject->id }}" {{ (old('subject_id', $grade->subject_id) == $subject->id) ? 'selected' : '' }}>
                    {{ $subject->nombre }}
                </option>
            @endforeach
        </select><br><br>

        <label>Docente:</label><br>
        <select name="teacher_id">
            @foreach($teachers as $teacher)
                <option value="{{ $teacher->id }}" {{ (old('teacher_id', $grade->teacher_id) == $teacher->id) ? 'selected' : '' }}>
                    {{ $teacher->nombre }} {{ $teacher->apellido }}
                </option>
            @endforeach
        </select><br><br>

        <label>Nota:</label><br>
        <input type="number" step="0.01" min="0" max="10" name="nota" value="{{ old('nota', $grade->nota) }}"><br><br>

        <label>Trimestre:</label><br>
        <select name="trimestre">
            <option value="1" {{ (old('trimestre', $grade->trimestre) == '1') ? 'selected' : '' }}>1</option>
            <option value="2" {{ (old('trimestre', $grade->trimestre) == '2') ? 'selected' : '' }}>2</option>
            <option value="3" {{ (old('trimestre', $grade->trimestre) == '3') ? 'selected' : '' }}>3</option>
        </select><br><br>

        <label>Comentario:</label><br>
        <textarea name="comentario">{{ old('comentario', $grade->comentario) }}</textarea><br><br>

        <button type="submit">Actualizar</button>
    </form>

    <br>
    <a href="{{ route('grades.index') }}">Volver al listado</a>
</body>
</html>
