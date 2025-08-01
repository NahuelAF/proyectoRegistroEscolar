<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Panel del Estudiante
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <ul class="list-disc ml-6">
                    <li><a href="{{ route('subjects.index') }}">Materias Inscritas</a></li>
                    <li><a href="{{ route('grades.index') }}">Mis Notas</a></li>
                    <li><a href="{{ route('attendances.index') }}">Asistencias</a></li>
                </ul>
            </div>
        </div>
    </div>
</x-app-layout>
