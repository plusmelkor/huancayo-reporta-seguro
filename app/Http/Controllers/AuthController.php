<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegistroRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Autenticación: registro, inicio y cierre de sesión.
 *
 * Seguridad aplicada:
 *  - Contraseñas cifradas con bcrypt (cast "hashed" del modelo User).
 *  - Límite de 5 intentos por minuto en login y registro (middleware throttle en las rutas).
 *  - Regeneración del ID de sesión al iniciar sesión (evita la fijación de sesión).
 *  - Invalidación de la sesión y del token CSRF al cerrar sesión.
 */
class AuthController extends Controller
{
    public function mostrarLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credenciales = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Ingresa tu correo electrónico.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'password.required' => 'Ingresa tu contraseña.',
        ]);

        if (! Auth::attempt($credenciales, $request->boolean('recordar'))) {
            // Mensaje genérico: no revela si el correo existe o no.
            return back()
                ->withErrors(['email' => 'El correo o la contraseña no son correctos.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('reportes.index'))
            ->with('exito', 'Bienvenido, '.Auth::user()->name.'.');
    }

    public function mostrarRegistro(): View
    {
        return view('auth.registro');
    }

    public function registro(RegistroRequest $request): RedirectResponse
    {
        // Todo usuario nuevo es "ciudadano": el rol no se toma del formulario.
        $usuario = User::create($request->only('name', 'email', 'password'));

        Auth::login($usuario);
        $request->session()->regenerate();

        return redirect()->route('reportes.create')
            ->with('exito', 'Cuenta creada. Ya puedes registrar tu primer reporte.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('inicio')->with('exito', 'Cerraste sesión correctamente.');
    }
}
