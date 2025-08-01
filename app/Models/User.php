<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relación uno a uno con Student
    public function student()
    {
        return $this->hasOne(Student::class, 'user_id');
    }

    // Relación uno a uno con Teacher
    public function teacher()
    {
        return $this->hasOne(Teacher::class, 'user_id');
    }

    // Verifica si es alumno
    public function isAlumno(): bool
    {
        return $this->role === 'estudiante';
    }

    // Verifica si es docente
    public function isDocente(): bool
    {
        return $this->role === 'docente';
    }

    // Retorna el perfil (Student o Teacher) según el rol
    public function profile()
    {
        return $this->isAlumno() ? $this->student : $this->teacher;
    }
}
