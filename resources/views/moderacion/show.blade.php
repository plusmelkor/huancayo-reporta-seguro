@extends('layouts.app')

@section('titulo', 'Revisar reporte #'.$reporte->id)

@section('contenido')
<a href="{{ route('moderacion.index') }}" class="small">&larr; Volver a moderación</a>

<div class="d-flex flex-wrap justify-content-between align-items-start gap-2 my-3">
    <div>
        <h1 class="h4 mb-1">{{ $reporte->titulo }}</h1>
        <span class="badge text-bg-{{ $reporte->colorEstado() }}">{{ $reporte->etiquetaEstado() }}</span>
        <span class="text-muted small ms-2">#{{ $reporte->id }} · {{ $reporte->created_at->format('d/m/Y H:i') }}</span>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-sm-4">Tipo de delito</dt><dd class="col-sm-8">{{ $reporte->categoria->nombre }}</dd>
                    <dt class="col-sm-4">Distrito</dt><dd class="col-sm-8">{{ $reporte->distrito->nombre }}</dd>
                    <dt class="col-sm-4">Fecha y franja</dt><dd class="col-sm-8">{{ $reporte->fecha_hecho->format('d/m/Y') }} · {{ $reporte->etiquetaFranja() }}</dd>
                    <dt class="col-sm-4">Referencia</dt><dd class="col-sm-8">{{ $reporte->direccion_referencia ?: '—' }}</dd>
                    <dt class="col-sm-4">Autor</dt>
                    <dd class="col-sm-8">
                        {{ $reporte->autor->name }} <span class="text-muted small">({{ $reporte->autor->email }})</span><br>
                        <span class="small text-muted">Visible solo para moderación. Publicación: {{ $reporte->anonimo ? 'anónima' : 'con nombre' }}.</span>
                    </dd>
                    <dt class="col-sm-4">Denuncia PNP</dt><dd class="col-sm-8">{{ $reporte->denuncio_pnp ? 'Sí' : 'No' }}</dd>
                </dl>
                <hr>
                <p class="mb-0">{!! nl2br(e($reporte->descripcion)) !!}</p>
            </div>
        </div>

        @if($reporte->foto_path)
            <div class="card border-0 shadow-sm mb-3">
                <img src="{{ asset('storage/'.$reporte->foto_path) }}" class="card-img-top" alt="Foto del lugar del hecho">
            </div>
        @endif

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <h2 class="h6">Antes de verificar, confirma que:</h2>
                <ul class="small mb-0">
                    <li>No hay nombres, apodos, placas ni rostros de presuntos autores.</li>
                    <li>La descripción corresponde a un delito en la vía pública.</li>
                    <li>La ubicación y la fecha son coherentes con el relato.</li>
                    <li>No contiene insultos ni lenguaje discriminatorio.</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body p-2"><div id="mapa-detalle" class="mapa-formulario"></div></div>
        </div>

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <h2 class="h6">Cambiar estado</h2>
                <form method="POST" action="{{ route('moderacion.actualizar', $reporte) }}">
                    @csrf
                    @method('PATCH')
                    <div class="mb-2">
                        <select name="estado" class="form-select" required aria-label="Nuevo estado">
                            @foreach(\App\Models\Reporte::ESTADOS as $clave => $etiqueta)
                                <option value="{{ $clave }}" @selected(old('estado', $reporte->estado) === $clave)>{{ $etiqueta }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-2">
                        <textarea name="comentario" rows="3" maxlength="500" class="form-control"
                                  placeholder="Comentario (obligatorio si rechazas el reporte)">{{ old('comentario') }}</textarea>
                    </div>
                    <button type="submit" class="btn btn-dark w-100">Guardar</button>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h2 class="h6">Historial de auditoría</h2>
                <ul class="list-unstyled small mb-0">
                    @foreach($reporte->historial as $evento)
                        <li class="border-bottom py-2">
                            <strong>{{ $evento->etiquetaEstadoNuevo() }}</strong>
                            <span class="text-muted">· {{ $evento->usuario?->name ?? 'Sistema' }} · {{ $evento->created_at->format('d/m/Y H:i') }}</span>
                            @if($evento->comentario)<div>{{ $evento->comentario }}</div>@endif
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
