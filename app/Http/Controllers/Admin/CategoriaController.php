<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CategoriaRequest;
use App\Models\Categoria;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * CRUD de categorías de delito (solo administrador).
 */
class CategoriaController extends Controller
{
    public function index(): View
    {
        $categorias = Categoria::withCount('reportes')->orderBy('nombre')->paginate(15);

        return view('admin.categorias.index', compact('categorias'));
    }

    public function create(): View
    {
        return view('admin.categorias.form', ['categoria' => new Categoria(['color' => '#dc3545', 'activo' => true])]);
    }

    public function store(CategoriaRequest $request): RedirectResponse
    {
        Categoria::create($request->validated());

        return redirect()->route('admin.categorias.index')->with('exito', 'Categoría creada.');
    }

    public function edit(Categoria $categoria): View
    {
        return view('admin.categorias.form', compact('categoria'));
    }

    public function update(CategoriaRequest $request, Categoria $categoria): RedirectResponse
    {
        $categoria->update($request->validated());

        return redirect()->route('admin.categorias.index')->with('exito', 'Categoría actualizada.');
    }

    /**
     * Una categoría con reportes no se borra (se perdería el historial):
     * se desactiva para que no aparezca en el formulario.
     */
    public function destroy(Categoria $categoria): RedirectResponse
    {
        if ($categoria->reportes()->exists()) {
            $categoria->update(['activo' => false]);

            return back()->with('aviso', 'La categoría tiene reportes asociados: se desactivó en lugar de eliminarse.');
        }

        $categoria->delete();

        return back()->with('exito', 'Categoría eliminada.');
    }
}
