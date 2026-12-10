<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Distrito;
use App\Models\Reporte;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Panel de moderación (roles moderador y admin).
 * Un reporte solo aparece en el mapa público cuando un moderador lo verifica.
 */
class ModeracionController extends Controller
{
    public function index(Request $request): View
    {
        $estado = $request->query('estado', Reporte::ESTADO_PENDIENTE);
        if (! array_key_exists($estado, Reporte::ESTADOS)) {
            $estado = Reporte::ESTADO_PENDIENTE;
        }

        $reportes = Reporte::query()
            ->with(['categoria', 'distrito', 'autor'])
            ->where('estado', $estado)
            ->when($request->integer('distrito_id'), fn ($q, $id) => $q->where('distrito_id', $id))
            ->when($request->integer('categoria_id'), fn ($q, $id) => $q->where('categoria_id', $id))
            ->oldest() // primero los más antiguos: se atienden en orden de llegada
            ->paginate(15)
            ->withQueryString();

        $conteos = Reporte::query()
            ->selectRaw('estado, COUNT(*) as total')
            ->groupBy('estado')
            ->pluck('total', 'estado');

        return view('moderacion.index', [
            'reportes' => $reportes,
            'estado' => $estado,
            'conteos' => $conteos,
            'categorias' => Categoria::activas()->get(),
            'distritos' => Distrito::activos()->get(),
        ]);
    }

    public function show(Reporte $reporte): View
    {
        Gate::authorize('moderar', $reporte);

        $reporte->load(['categoria', 'distrito', 'autor', 'historial.usuario']);

        return view('moderacion.show', compact('reporte'));
    }

    public function actualizar(Request $request, Reporte $reporte): RedirectResponse
    {
        Gate::authorize('moderar', $reporte);

        $datos = $request->validate([
            'estado' => ['required', Rule::in(array_keys(Reporte::ESTADOS))],
            // El rechazo siempre se justifica, para que el ciudadano sepa por qué.
            'comentario' => ['nullable', 'string', 'max:500', 'required_if:estado,'.Reporte::ESTADO_RECHAZADO],
        ], [
            'estado.required' => 'Selecciona el nuevo estado.',
            'estado.in' => 'El estado seleccionado no es válido.',
            'comentario.required_if' => 'Indica el motivo del rechazo.',
            'comentario.max' => 'El comentario no debe superar 500 caracteres.',
        ]);

        if ($datos['estado'] === $reporte->estado) {
            return back()->with('aviso', 'El reporte ya tenía ese estado.');
        }

        $reporte->cambiarEstado($datos['estado'], $request->user(), $datos['comentario'] ?? null);

        return redirect()->route('moderacion.index')
            ->with('exito', "Reporte #{$reporte->id} marcado como «{$reporte->etiquetaEstado()}».");
    }
}
