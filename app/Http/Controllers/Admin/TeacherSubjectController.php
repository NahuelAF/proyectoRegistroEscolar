<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teacher;
use App\Models\Subject;
use Illuminate\Http\Request;

class TeacherSubjectController extends Controller
{
    public function edit(Teacher $teacher)
    {
        $subjects = Subject::all();
        $teacherSubjects = $teacher->subjects->pluck('id')->toArray();

        return view('admin.teachers.subjects', compact('teacher', 'subjects', 'teacherSubjects'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        $teacher->subjects()->sync($request->input('subjects', []));

        return redirect()->route('admin.teachers.subjects.edit', $teacher)->with('success', 'Materias asignadas correctamente.');
    }
}
