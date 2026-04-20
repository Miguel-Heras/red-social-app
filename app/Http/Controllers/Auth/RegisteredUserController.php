<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
{
        // 1. VALIDACIÓN: Asegura que el usuario no mande basura o correos repetidos
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        // 2. GUARDADO EN LA BASE DE DATOS: 
        // Llama al "Modelo" User para ejecutar el INSERT INTO en MySQL
        // y encripta la contraseña usando Hash::make()
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // 3. EVENTOS: Dispara un evento interno de Laravel indicando que hay un nuevo usuario
        event(new Registered($user));

        // 4. AUTENTICACIÓN: Inicia la sesión del usuario inmediatamente después de registrarse
        Auth::login($user);

        // 5. REDIRECCIÓN: Lo manda al muro de la red social (la ruta que configuramos antes)
        return redirect(route('dashboard', absolute: false));
    }
}
