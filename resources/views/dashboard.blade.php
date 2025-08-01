<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Bienvenido al Panel
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @php
                $role = Auth::user()->role;
            @endphp

            @if ($role === 'admin')
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-bold mb-4">Panel de Administrador</h3>
                    <ul class="list-disc ml-6">
                        <li><a href="{{ route('teachers.index') }}">Gestionar Docentes</a></li>
                        <li><a href="{{ route('students.index') }}">Gestionar Estudiantes</a></li>
                        <li><a href="{{ route('subjects.index') }}">Gestionar Materias</a></li>
                        <li><a href="{{ route('enrollments.index') }}">Inscripciones</a></li>
                        <li><a href="{{ route('grades.index') }}">Notas</a></li>
                    </ul>
                </div>

            @elseif ($role === 'docente')
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-bold mb-4">Panel del Docente</h3>
                    <ul class="list-disc ml-6">
                        <li><a href="{{ route('subjects.index') }}">Mis Materias</a></li>
                        <li><a href="{{ route('grades.index') }}">Registrar Notas</a></li>
                        <li><a href="{{ route('attendances.index') }}">Asistencias</a></li>
                    </ul>
                </div>

            @elseif ($role === 'estudiante')
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-bold mb-4">Panel del Alumno</h3>
                    <ul class="list-disc ml-6">
                        <li><a href="{{ route('subjects.index') }}">Materias Inscritas</a></li>
                        <li><a href="{{ route('grades.index') }}">Mis Notas</a></li>
                        <li><a href="{{ route('attendances.index') }}">Asistencias</a></li>
                    </ul>
                </div>

            @else
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <p>Rol no asignado.</p>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
