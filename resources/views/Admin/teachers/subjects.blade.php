@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Asignar Materias a {{ $teacher->nombre }} {{ $teacher->apellido }}</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('admin.teachers.subjects.update', $teacher) }}">
        @csrf

        <div class="form-group">
            @foreach($subjects as $subject)
                <div class="form-check">
                    <input type="checkbox" name="subjects[]" value="{{ $subject->id }}"
                        {{ in_array($subject->id, $teacherSubjects) ? 'checked' : '' }} class="form-check-input">
                    <label class="form-check-label">{{ $subject->nombre }}</label>
                </div>
            @endforeach
        </div>

        <button type="submit" class="btn btn-primary mt-3">Guardar asignaciones</button>
    </form>
</div>
@endsection
