<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Muestra la vista de registro.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Maneja una solicitud de registro entrante.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'role' => 'required|in:student,teacher',
            'dni' => 'required|string|max:20',
            'apellido' => 'required|string|max:255',
            'fecha_nacimiento' => 'nullable|date',
            'especialidad' => 'nullable|string|max:255',
        ]);

        // 🔁 Normalización de roles
        $normalizedRole = match ($request->role) {
            'student' => 'estudiante',
            'teacher' => 'docente',
            default => $request->role,
        };

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $normalizedRole,
        ]);

        if ($normalizedRole === 'estudiante') {
            Student::create([
                'user_id' => $user->id,
                'dni' => $request->dni,
                'nombre' => $request->name,
                'apellido' => $request->apellido,
                'fecha_nacimiento' => $request->fecha_nacimiento ?? null,
            ]);
        }

        if ($normalizedRole === 'docente') {
            Teacher::create([
                'user_id' => $user->id,
                'dni' => $request->dni,
                'nombre' => $request->name,
                'apellido' => $request->apellido,
                'especialidad' => $request->especialidad ?? '',
            ]);
        }

        event(new Registered($user));

        Auth::login($user);

        return redirect()->route('dashboard');
    }
}
