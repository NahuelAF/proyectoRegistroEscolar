<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'dni' => 'required|unique:students,dni',
            'nombre' => 'required',
            'apellido' => 'required',
            'fecha_nacimiento' => 'nullable|date',
        ]);

        Student::create($request->all());

        return redirect()->route('students.index')->with('success', 'Alumno creado con éxito.');
    }

    public function show(Student $student)
    {
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $request->validate([
            'dni' => 'required|unique:students,dni,' . $student->id,
            'nombre' => 'required',
            'apellido' => 'required',
            'fecha_nacimiento' => 'nullable|date',
        ]);

        $student->update($request->all());

        return redirect()->route('students.index')->with('success', 'Alumno actualizado con éxito.');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Alumno eliminado.');
    }
}
