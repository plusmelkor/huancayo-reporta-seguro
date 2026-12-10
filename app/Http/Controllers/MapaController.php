<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Distrito;
use App\Models\Reporte;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Páginas públicas: inicio, mapa de zonas de riesgo y estadísticas.
 *
 * Solo se publican reportes verificados o atendidos, sin el nombre del autor
 * y con la ubicación redondeada (unos 100 m) para proteger a las víctimas.
 */
class MapaController extends Controller
{
    public function inicio(): View
    {
        $totalPublicos = Reporte::publicos()->count();
        $ultimos = Reporte::publicos()
            ->with(['categoria', 'distrito'])
            ->latest('fecha_hecho')
            ->take(5)
            ->get();

        return view('inicio', compact('totalPublicos', 'ultimos'));
    }

    public function mapa(): View
    {
        return view('mapa.index', [
            'categorias' => Categoria::activas()->get(),
            'distritos' => Distrito::activos()->get(),
            'franjas' => Reporte::FRANJAS,
        ]);
    }

    /**
     * Datos del mapa en formato JSON (consumidos por Leaflet).
     * Filtros opcionales: categoria_id, distrito_id, franja.
     */
    public function datosMapa(Request $request): JsonResponse
    {
        $filtros = $request->validate([
            'categoria_id' => ['nullable', 'integer'],
            'distrito_id' => ['nullable', 'integer'],
            'franja' => ['nullable', 'in:'.implode(',', array_keys(Reporte::FRANJAS))],
        ]);

        $reportes = Reporte::publicos()
            ->with(['categoria:id,nombre,color', 'distrito:id,nombre'])
            ->when($filtros['categoria_id'] ?? null, fn ($q, $id) => $q->where('categoria_id', $id))
            ->when($filtros['distrito_id'] ?? null, fn ($q, $id) => $q->where('distrito_id', $id))
            ->when($filtros['franja'] ?? null, fn ($q, $franja) => $q->where('franja_horaria', $franja))
            ->latest('fecha_hecho')
            ->limit(500)
            ->get()
            ->map(fn (Reporte $r) => [
                // Solo datos públicos: sin autor, sin foto, sin descripción libre.
                'id' => $r->id,
                'titulo' => $r->titulo,
                'categoria' => $r->categoria->nombre,
                'color' => $r->categoria->color,
                'distrito' => $r->distrito->nombre,
                'franja' => $r->etiquetaFranja(),
                'mes' => $r->fecha_hecho->format('m/Y'),
                'lat' => $r->latitudPublica(),
                'lng' => $r->longitudPublica(),
            ]);

        return response()->json($reportes);
    }

    public function estadisticas(): View
    {
        $total = Reporte::publicos()->count();

        $porCategoria = Reporte::publicos()
            ->join('categorias', 'categorias.id', '=', 'reportes.categoria_id')
            ->select('categorias.nombre', 'categorias.color', DB::raw('COUNT(*) as total'))
            ->groupBy('categorias.nombre', 'categorias.color')
            ->orderByDesc('total')
            ->get();

        $porDistrito = Reporte::publicos()
            ->join('distritos', 'distritos.id', '=', 'reportes.distrito_id')
            ->select('distritos.nombre', DB::raw('COUNT(*) as total'))
            ->groupBy('distritos.nombre')
            ->orderByDesc('total')
            ->get();

        $porFranjaBruto = Reporte::publicos()
            ->select('franja_horaria', DB::raw('COUNT(*) as total'))
            ->groupBy('franja_horaria')
            ->pluck('total', 'franja_horaria');

        // Se respeta el orden natural del día, no el de la consulta.
        $porFranja = collect(Reporte::FRANJAS)->map(fn ($etiqueta, $clave) => [
            'nombre' => $etiqueta,
            'total' => (int) ($porFranjaBruto[$clave] ?? 0),
        ])->values();

        $denunciados = Reporte::publicos()->where('denuncio_pnp', true)->count();

        return view('estadisticas.index', compact(
            'total', 'porCategoria', 'porDistrito', 'porFranja', 'denunciados'
        ));
    }
}
