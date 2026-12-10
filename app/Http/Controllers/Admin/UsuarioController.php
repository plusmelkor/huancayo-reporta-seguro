<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Gestión de usuarios y asignación de roles (solo administrador).
 */
class UsuarioController extends Controller
{
    public function index(Request $request): View
    {
        $buscar = trim((string) $request->query('buscar', ''));

        $usuarios = User::query()
            ->withCount('reportes')
            ->when($buscar !== '', function ($q) use ($buscar) {
                // Consulta parametrizada: el texto buscado nunca se concatena al SQL.
                $q->where(fn ($q) => $q->where('name', 'like', "%{$buscar}%")
                    ->orWhere('email', 'like', "%{$buscar}%"));
            })
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.usuarios.index', compact('usuarios', 'buscar'));
    }

    public function actualizarRol(Request $request, User $usuario): RedirectResponse
    {
        $datos = $request->validate([
            'rol' => ['required', Rule::in(array_keys(User::ROLES))],
        ]);

        // Un administrador no puede quitarse su propio rol (evita quedarse sin administradores).
        if ($usuario->is($request->user())) {
            return back()->with('aviso', 'No puedes cambiar tu propio rol.');
        }

        // forceFill porque "rol" no es asignable de forma masiva.
        $usuario->forceFill(['rol' => $datos['rol']])->save();

        return back()->with('exito', "Rol de {$usuario->name} actualizado a ".User::ROLES[$datos['rol']].'.');
    }
}
