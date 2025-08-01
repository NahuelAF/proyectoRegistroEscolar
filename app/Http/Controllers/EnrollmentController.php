<?php

namespace App\Http\Controllers;

use App\Models\Enrollment;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EnrollmentController extends Controller
{
    public function index()
    {
        $enrollments = Enrollment::with('student', 'subject')->get();
        return view('enrollments.index', compact('enrollments'));
    }

    public function create()
    {
        $students = Student::all();
        $subjects = Subject::all();
        return view('enrollments.create', compact('students', 'subjects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'anio' => [
                'required',
                'digits:4',
                'integer',
                'min:1900',
                'max:' . (date('Y') + 1),
                Rule::unique('enrollments')->where(fn ($q) =>
                    $q->where('student_id', $request->student_id)
                      ->where('subject_id', $request->subject_id)
                      ->where('anio', $request->anio)
                ),
            ],
        ]);

        Enrollment::create($validated);

        return redirect()->route('enrollments.index')->with('success', 'Inscripción creada con éxito.');
    }

    public function show(Enrollment $enrollment)
    {
        return view('enrollments.show', compact('enrollment'));
    }

    public function edit(Enrollment $enrollment)
    {
        $students = Student::all();
        $subjects = Subject::all();
        return view('enrollments.edit', compact('enrollment', 'students', 'subjects'));
    }

    public function update(Request $request, Enrollment $enrollment)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'anio' => [
                'required',
                'digits:4',
                'integer',
                'min:1900',
                'max:' . (date('Y') + 1),
                Rule::unique('enrollments')
                    ->ignore($enrollment->id)
                    ->where(fn ($q) =>
                        $q->where('student_id', $request->student_id)
                          ->where('subject_id', $request->subject_id)
                          ->where('anio', $request->anio)
                    ),
            ],
        ]);

        $enrollment->update($validated);

        return redirect()->route('enrollments.index')->with('success', 'Inscripción actualizada.');
    }

    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();
        return redirect()->route('enrollments.index')->with('success', 'Inscripción eliminada.');
    }
}
