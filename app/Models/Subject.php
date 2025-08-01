<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    // Docentes que dictan esta materia
    public function teachers()
    {
        return $this->belongsToMany(Teacher::class, 'subject_teacher');
    }

    // Alumnos inscriptos a esta materia
    public function students()
    {
        return $this->belongsToMany(Student::class, 'enrollments');
    }

    // Notas de esta materia
    public function grades()
    {
        return $this->hasMany(Grade::class);
    }

    // Asistencias relacionadas a esta materia
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}
