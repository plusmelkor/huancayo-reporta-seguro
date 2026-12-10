<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\DistritoRequest;
use App\Models\Distrito;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * CRUD de distritos (solo administrador).
 */
class DistritoController extends Controller
{
    public function index(): View
    {
        $distritos = Distrito::withCount('reportes')->orderBy('nombre')->paginate(15);

        return view('admin.distritos.index', compact('distritos'));
    }

    public function create(): View
    {
        return view('admin.distritos.form', [
            'distrito' => new Distrito(['provincia' => 'Huancayo', 'activo' => true]),
        ]);
    }

    public function store(DistritoRequest $request): RedirectResponse
    {
        Distrito::create($request->validated());

        return redirect()->route('admin.distritos.index')->with('exito', 'Distrito creado.');
    }

    public function edit(Distrito $distrito): View
    {
        return view('admin.distritos.form', compact('distrito'));
    }

    public function update(DistritoRequest $request, Distrito $distrito): RedirectResponse
    {
        $distrito->update($request->validated());

        return redirect()->route('admin.distritos.index')->with('exito', 'Distrito actualizado.');
    }

    public function destroy(Distrito $distrito): RedirectResponse
    {
        if ($distrito->reportes()->exists()) {
            $distrito->update(['activo' => false]);

            return back()->with('aviso', 'El distrito tiene reportes asociados: se desactivó en lugar de eliminarse.');
        }

        $distrito->delete();

        return back()->with('exito', 'Distrito eliminado.');
    }
}
