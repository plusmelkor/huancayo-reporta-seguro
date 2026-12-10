@extends('layouts.app')

@section('titulo', 'Mapa de zonas de riesgo')

@section('contenido')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h1 class="h4 mb-0">Mapa de zonas de riesgo</h1>
        <p class="text-muted small mb-0">Reportes verificados. La ubicación es aproximada (unos 100 m) para proteger a las víctimas.</p>
    </div>
    <span id="contador" class="badge text-bg-dark fs-6">Cargando...</span>
</div>

<form id="filtros" class="row g-2 mb-3">
    <div class="col-md-4">
        <select name="categoria_id" class="form-select" aria-label="Filtrar por tipo de delito">
            <option value="">Todos los tipos de delito</option>
            @foreach($categorias as $categoria)
                <option value="{{ $categoria->id }}">{{ $categoria->nombre }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <select name="distrito_id" class="form-select" aria-label="Filtrar por distrito">
            <option value="">Todos los distritos</option>
            @foreach($distritos as $distrito)
                <option value="{{ $distrito->id }}" data-lat="{{ $distrito->latitud }}" data-lng="{{ $distrito->longitud }}">{{ $distrito->nombre }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <select name="franja" class="form-select" aria-label="Filtrar por franja horaria">
            <option value="">Todas las franjas horarias</option>
            @foreach($franjas as $clave => $etiqueta)
                <option value="{{ $clave }}">{{ $etiqueta }}</option>
            @endforeach
        </select>
    </div>
</form>

<div id="mapa" class="mapa border shadow-sm"></div>

<div class="mt-3 small">
    @foreach($categorias as $categoria)
        <span class="me-3 text-nowrap"><span class="leyenda-color" style="background: {{ $categoria->color }}"></span>{{ $categoria->nombre }}</span>
    @endforeach
</div>

@include('partials.leaflet')
@push('scripts')
<script>
    (function () {
        const mapa = L.map('mapa').setView(HRS.centro, HRS.zoom);
        HRS.capaBase().addTo(mapa);

        const capaReportes = L.layerGroup().addTo(mapa);
        const formulario = document.getElementById('filtros');
        const contador = document.getElementById('contador');
        const urlDatos = @json(route('mapa.datos'));

        /**
         * El contenido del popup se arma con textContent (no innerHTML)
         * para que ningún texto de un reporte pueda inyectar código (XSS).
         */
        function crearPopup(r) {
            const caja = document.createElement('div');
            const titulo = document.createElement('strong');
            titulo.textContent = r.categoria;
            const detalle = document.createElement('div');
            detalle.className = 'small';
            detalle.textContent = r.titulo;
            const meta = document.createElement('div');
            meta.className = 'small text-muted';
            meta.textContent = r.distrito + ' · ' + r.franja + ' · ' + r.mes;
            caja.append(titulo, detalle, meta);
            return caja;
        }

        async function cargar() {
            const parametros = new URLSearchParams(new FormData(formulario));
            contador.textContent = 'Cargando...';

            try {
                const respuesta = await fetch(urlDatos + '?' + parametros.toString(), {
                    headers: { 'Accept': 'application/json' }
                });
                if (!respuesta.ok) throw new Error('HTTP ' + respuesta.status);
                const reportes = await respuesta.json();

                capaReportes.clearLayers();
                reportes.forEach((r) => {
                    L.circleMarker([r.lat, r.lng], {
                        radius: 9, color: r.color, fillColor: r.color, fillOpacity: 0.55, weight: 2
                    }).bindPopup(crearPopup(r)).addTo(capaReportes);
                });

                contador.textContent = reportes.length + (reportes.length === 1 ? ' reporte' : ' reportes');
            } catch (error) {
                contador.textContent = 'No se pudo cargar el mapa';
                console.error(error);
            }
        }

        formulario.addEventListener('change', (e) => {
            // Si se elige un distrito, se centra el mapa en él.
            if (e.target.name === 'distrito_id' && e.target.value) {
                const opcion = e.target.selectedOptions[0];
                mapa.setView([parseFloat(opcion.dataset.lat), parseFloat(opcion.dataset.lng)], 15);
            }
            cargar();
        });

        cargar();
    })();
</script>
@endpush
@endsection
