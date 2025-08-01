<?php

namespace App\Http\Controllers;

use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GradeController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'estudiante') {
            $student = $user->student;
            $grades = Grade::with('student', 'subject', 'teacher')
                ->where('student_id', $student->id)
                ->get();
        } elseif ($user->role === 'docente') {
            $teacher = $user->teacher;
            $grades = Grade::with('student', 'subject', 'teacher')
                ->where('teacher_id', $teacher->id)
                ->get();
        } else {
            // Admin u otro rol
            $grades = Grade::with('student', 'subject', 'teacher')->get();
        }

        return view('grades.index', compact('grades'));
    }

    public function create()
    {
        if (Auth::user()->role === 'estudiante') {
            abort(403, 'Acceso no autorizado.');
        }

        $students = Student::all();
        $subjects = Subject::all();
        $teachers = Teacher::all();

        return view('grades.create', compact('students', 'subjects', 'teachers'));
    }

    public function store(Request $request)
    {
        if (Auth::user()->role === 'estudiante') {
            abort(403, 'Acceso no autorizado.');
        }

        $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'nota' => 'required|numeric|min:0|max:10',
        ]);

        Grade::create($request->all());

        return redirect()->route('grades.index')->with('success', 'Nota creada correctamente.');
    }

    public function edit(Grade $grade)
    {
        if (Auth::user()->role === 'estudiante') {
            abort(403, 'Acceso no autorizado.');
        }

        $students = Student::all();
        $subjects = Subject::all();
        $teachers = Teacher::all();

        return view('grades.edit', compact('grade', 'students', 'subjects', 'teachers'));
    }

    public function update(Request $request, Grade $grade)
    {
        if (Auth::user()->role === 'estudiante') {
            abort(403, 'Acceso no autorizado.');
        }

        $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'nota' => 'required|numeric|min:0|max:10',
        ]);

        $grade->update($request->all());

        return redirect()->route('grades.index')->with('success', 'Nota actualizada correctamente.');
    }

    public function show(Grade $grade)
{
    if (Auth::user()->role === 'estudiante' && Auth::user()->student->id !== $grade->student_id) {
        abort(403, 'No puedes ver notas de otros estudiantes.');
    }

    if (Auth::user()->role === 'docente' && Auth::user()->teacher->id !== $grade->teacher_id) {
        abort(403, 'No puedes ver notas que no hayas asignado.');
    }

    $grade->load('student', 'subject', 'teacher');

    return view('grades.show', compact('grade'));
}


    public function destroy(Grade $grade)
    {
        if (Auth::user()->role === 'estudiante') {
            abort(403, 'Acceso no autorizado.');
        }

        $grade->delete();

        return redirect()->route('grades.index')->with('success', 'Nota eliminada correctamente.');
    }
}
