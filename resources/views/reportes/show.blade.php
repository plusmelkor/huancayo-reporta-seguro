@extends('layouts.app')

@section('titulo', 'Reporte #'.$reporte->id)

@section('contenido')
<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
    <div>
        <h1 class="h4 mb-1">{{ $reporte->titulo }}</h1>
        <span class="badge text-bg-{{ $reporte->colorEstado() }}">{{ $reporte->etiquetaEstado() }}</span>
        <span class="text-muted small ms-2">Reporte #{{ $reporte->id }} · enviado el {{ $reporte->created_at->format('d/m/Y H:i') }}</span>
    </div>
    <div class="d-flex gap-2">
        @can('update', $reporte)
            <a href="{{ route('reportes.edit', $reporte) }}" class="btn btn-outline-secondary">Editar</a>
        @endcan
        @can('delete', $reporte)
            <form method="POST" action="{{ route('reportes.destroy', $reporte) }}"
                  onsubmit="return confirm('¿Eliminar este reporte? Esta acción no se puede deshacer.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger">Eliminar</button>
            </form>
        @endcan
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Tipo de delito</dt><dd class="col-sm-8">{{ $reporte->categoria->nombre }}</dd>
                    <dt class="col-sm-4">Distrito</dt><dd class="col-sm-8">{{ $reporte->distrito->nombre }}</dd>
                    <dt class="col-sm-4">Fecha</dt><dd class="col-sm-8">{{ $reporte->fecha_hecho->format('d/m/Y') }}</dd>
                    <dt class="col-sm-4">Franja horaria</dt><dd class="col-sm-8">{{ $reporte->etiquetaFranja() }}</dd>
                    <dt class="col-sm-4">Referencia</dt><dd class="col-sm-8">{{ $reporte->direccion_referencia ?: '—' }}</dd>
                    <dt class="col-sm-4">Publicación</dt><dd class="col-sm-8">{{ $reporte->anonimo ? 'Anónima' : 'Con tu nombre' }}</dd>
                    <dt class="col-sm-4">Denuncia PNP</dt><dd class="col-sm-8">{{ $reporte->denuncio_pnp ? 'Sí, ya denunció' : 'Aún no' }}</dd>
                </dl>
                <hr>
                {{-- nl2br(e(...)): primero se escapa el HTML y luego se respetan los saltos de línea --}}
                <p class="mb-0">{!! nl2br(e($reporte->descripcion)) !!}</p>
            </div>
        </div>

        @if($reporte->foto_path)
            <div class="card border-0 shadow-sm mb-3">
                <img src="{{ asset('storage/'.$reporte->foto_path) }}" class="card-img-top" alt="Foto del lugar del hecho">
            </div>
        @endif

        @unless($reporte->denuncio_pnp)
            <div class="alert alert-warning">
                Si fuiste víctima, te recomendamos formalizar la denuncia.
                <a href="{{ route('denunciar') }}">Así puedes hacerlo</a>.
            </div>
        @endunless
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body p-2">
                <div id="mapa-detalle" class="mapa-formulario"></div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h2 class="h6">Historial</h2>
                <ul class="list-unstyled small mb-0">
                    @foreach($reporte->historial as $evento)
                        <li class="border-bottom py-2">
                            <strong>{{ $evento->etiquetaEstadoNuevo() }}</strong>
                            <span class="text-muted">· {{ $evento->created_at->format('d/m/Y H:i') }}</span>
                            @if($evento->comentario)
                                <div>{{ $evento->comentario }}</div>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>

@include('partials.leaflet')
@push('scripts')
<script>
    (function () {
        const punto = [@json($reporte->latitud), @json($reporte->longitud)];
        const mapa = L.map('mapa-detalle').setView(punto, 17);
        HRS.capaBase().addTo(mapa);
        L.marker(punto).addTo(mapa);
    })();
</script>
@endpush
@endsection
