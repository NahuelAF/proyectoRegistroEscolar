<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AttendanceController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'estudiante') {
            $student = $user->student;
            $attendances = Attendance::with('student', 'subject')
                ->where('student_id', $student->id)
                ->get();
        } elseif ($user->role === 'docente') {
            $subjects = optional($user->teacher)->subjects?->pluck('id') ?? collect();
            $attendances = Attendance::with('student', 'subject')
                ->when($subjects->isNotEmpty(), fn($query) => $query->whereIn('subject_id', $subjects))
                ->get();
        } else {
            $attendances = Attendance::with('student', 'subject')->get();
        }

        return view('attendances.index', compact('attendances'));
    }

    public function create()
    {
        $user = Auth::user();

        if ($user->role !== 'docente') {
            abort(403);
        }

        $students = Student::all();
        $subjects = optional($user->teacher)->subjects ?? collect();

        return view('attendances.create', compact('students', 'subjects'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        if ($user->role !== 'docente') {
            abort(403);
        }

        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'fecha' => [
                'required',
                'date',
                Rule::unique('attendances')->where(fn($q) =>
                    $q->where('student_id', $request->student_id)
                      ->where('subject_id', $request->subject_id)
                      ->where('fecha', $request->fecha)
                ),
            ],
            'estado' => 'required|in:presente,ausente,justificado',
        ]);

        Attendance::create($validated);

        return redirect()->route('attendances.index')->with('success', 'Asistencia registrada correctamente.');
    }

    public function show(Attendance $attendance)
    {
        $user = Auth::user();

        if ($user->role === 'estudiante' && $attendance->student_id !== $user->student?->id) {
            abort(403);
        }

        if ($user->role === 'docente' && !optional($user->teacher)->subjects?->contains($attendance->subject_id)) {
            abort(403);
        }

        return view('attendances.show', compact('attendance'));
    }

    public function edit(Attendance $attendance)
    {
        $user = Auth::user();

        if (
            $user->role !== 'docente' ||
            !optional($user->teacher)->subjects?->contains($attendance->subject_id)
        ) {
            abort(403);
        }

        $students = Student::all();
        $subjects = optional($user->teacher)->subjects ?? collect();

        return view('attendances.edit', compact('attendance', 'students', 'subjects'));
    }

    public function update(Request $request, Attendance $attendance)
    {
        $user = Auth::user();

        if (
            $user->role !== 'docente' ||
            !optional($user->teacher)->subjects?->contains($attendance->subject_id)
        ) {
            abort(403);
        }

        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'subject_id' => 'required|exists:subjects,id',
            'fecha' => [
                'required',
                'date',
                Rule::unique('attendances')
                    ->ignore($attendance->id)
                    ->where(fn($q) =>
                        $q->where('student_id', $request->student_id)
                          ->where('subject_id', $request->subject_id)
                          ->where('fecha', $request->fecha)
                    ),
            ],
            'estado' => 'required|in:presente,ausente,justificado',
        ]);

        $attendance->update($validated);

        return redirect()->route('attendances.index')->with('success', 'Asistencia actualizada correctamente.');
    }

    public function destroy(Attendance $attendance)
    {
        $user = Auth::user();

        if (
            $user->role !== 'docente' ||
            !optional($user->teacher)->subjects?->contains($attendance->subject_id)
        ) {
            abort(403);
        }

        $attendance->delete();

        return redirect()->route('attendances.index')->with('success', 'Asistencia eliminada.');
    }
}
