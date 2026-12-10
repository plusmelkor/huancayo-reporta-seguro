<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReporteRequest;
use App\Models\Categoria;
use App\Models\Distrito;
use App\Models\Reporte;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * CRUD de reportes del ciudadano (controlador del patrón MVC).
 *
 * - index:   lista "Mis reportes".
 * - create / store:   formulario y registro de un reporte nuevo (nace pendiente).
 * - show:    detalle del reporte para su autor o para la moderación.
 * - edit / update:    solo el autor y solo mientras esté pendiente.
 * - destroy: el autor mientras esté pendiente, o un administrador.
 */
class ReporteController extends Controller
{
    /** Máximo de reportes por usuario cada 10 minutos (evita spam y reportes masivos). */
    private const MAX_REPORTES = 5;
    private const VENTANA_SEGUNDOS = 600;

    public function index(Request $request): View
    {
        $reportes = $request->user()->reportes()
            ->with(['categoria', 'distrito'])
            ->latest()
            ->paginate(10);

        return view('reportes.index', compact('reportes'));
    }

    public function create(): View
    {
        return view('reportes.create', $this->datosFormulario());
    }

    public function store(ReporteRequest $request): RedirectResponse
    {
        $clave = 'crear-reporte:'.$request->user()->id;

        if (RateLimiter::tooManyAttempts($clave, self::MAX_REPORTES)) {
            $minutos = (int) ceil(RateLimiter::availableIn($clave) / 60);

            return back()->withInput()->withErrors([
                'titulo' => "Has enviado muchos reportes seguidos. Intenta de nuevo en {$minutos} minuto(s).",
            ]);
        }

        RateLimiter::hit($clave, self::VENTANA_SEGUNDOS);

        $reporte = DB::transaction(function () use ($request) {
            $reporte = new Reporte($request->safe()->except(['foto', 'declaracion']));
            $reporte->user_id = $request->user()->id;
            $reporte->estado = Reporte::ESTADO_PENDIENTE;
            $reporte->foto_path = $this->guardarFoto($request);
            $reporte->save();

            $reporte->historial()->create([
                'user_id' => $request->user()->id,
                'estado_anterior' => null,
                'estado_nuevo' => Reporte::ESTADO_PENDIENTE,
                'comentario' => 'Reporte creado por el ciudadano.',
            ]);

            return $reporte;
        });

        return redirect()->route('reportes.show', $reporte)
            ->with('exito', 'Gracias. Tu reporte fue enviado y será revisado antes de publicarse en el mapa.');
    }

    public function show(Reporte $reporte): View
    {
        Gate::authorize('view', $reporte);

        $reporte->load(['categoria', 'distrito', 'historial.usuario']);

        return view('reportes.show', compact('reporte'));
    }

    public function edit(Reporte $reporte): View
    {
        Gate::authorize('update', $reporte);

        return view('reportes.edit', array_merge($this->datosFormulario(), compact('reporte')));
    }

    public function update(ReporteRequest $request, Reporte $reporte): RedirectResponse
    {
        Gate::authorize('update', $reporte);

        $reporte->fill($request->safe()->except(['foto', 'declaracion']));

        if ($request->hasFile('foto')) {
            $this->eliminarFoto($reporte);
            $reporte->foto_path = $this->guardarFoto($request);
        }

        if ($request->boolean('quitar_foto') && ! $request->hasFile('foto')) {
            $this->eliminarFoto($reporte);
            $reporte->foto_path = null;
        }

        $reporte->save();

        return redirect()->route('reportes.show', $reporte)->with('exito', 'Reporte actualizado.');
    }

    public function destroy(Reporte $reporte): RedirectResponse
    {
        Gate::authorize('delete', $reporte);

        $this->eliminarFoto($reporte);
        $reporte->delete();

        return redirect()->route('reportes.index')->with('exito', 'Reporte eliminado.');
    }

    // ------------------------------------------------------------------ Privados

    /** Catálogos que necesita el formulario. */
    private function datosFormulario(): array
    {
        return [
            'categorias' => Categoria::activas()->get(),
            'distritos' => Distrito::activos()->get(),
            'franjas' => Reporte::FRANJAS,
        ];
    }

    /**
     * Guarda la foto en storage/app/public/reportes con un nombre aleatorio
     * (nunca se usa el nombre original del archivo enviado por el usuario).
     */
    private function guardarFoto(Request $request): ?string
    {
        return $request->hasFile('foto')
            ? $request->file('foto')->store('reportes', 'public')
            : null;
    }

    private function eliminarFoto(Reporte $reporte): void
    {
        if ($reporte->foto_path) {
            Storage::disk('public')->delete($reporte->foto_path);
        }
    }
}
