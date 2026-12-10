{{--
    Formulario compartido para crear y editar reportes.
    Variables: $reporte (opcional), $categorias, $distritos, $franjas.
--}}
@php
    $reporte = $reporte ?? null;
    $esNuevo = $reporte === null;
@endphp

<div class="alert alert-info small">
    <strong>Importante:</strong> describe el hecho, no a las personas. No escribas nombres,
    apodos ni datos de presuntos autores, y si subes una foto, que sea solo del lugar.
    Este reporte <strong>no reemplaza la denuncia policial</strong>:
    <a href="{{ route('denunciar') }}" target="_blank">cómo denunciar</a>.
</div>

<div class="row g-3">
    <div class="col-md-6">
        <label for="categoria_id" class="form-label">Tipo de delito</label>
        <select id="categoria_id" name="categoria_id" class="form-select @error('categoria_id') is-invalid @enderror" required>
            <option value="">Selecciona...</option>
            @foreach($categorias as $categoria)
                <option value="{{ $categoria->id }}" @selected(old('categoria_id', $reporte?->categoria_id) == $categoria->id)>
                    {{ $categoria->nombre }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-6">
        <label for="distrito_id" class="form-label">Distrito</label>
        <select id="distrito_id" name="distrito_id" class="form-select @error('distrito_id') is-invalid @enderror" required>
            <option value="">Selecciona...</option>
            @foreach($distritos as $distrito)
                <option value="{{ $distrito->id }}" data-lat="{{ $distrito->latitud }}" data-lng="{{ $distrito->longitud }}"
                        @selected(old('distrito_id', $reporte?->distrito_id) == $distrito->id)>
                    {{ $distrito->nombre }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-12">
        <label for="titulo" class="form-label">Título breve</label>
        <input type="text" id="titulo" name="titulo" maxlength="120" required
               placeholder="Ej.: Arrebato de celular cerca al paradero"
               value="{{ old('titulo', $reporte?->titulo) }}"
               class="form-control @error('titulo') is-invalid @enderror">
    </div>

    <div class="col-12">
        <label for="descripcion" class="form-label">¿Qué pasó?</label>
        <textarea id="descripcion" name="descripcion" rows="4" maxlength="2000" required
                  placeholder="Describe cómo ocurrió el hecho (sin nombres de personas)."
                  class="form-control @error('descripcion') is-invalid @enderror">{{ old('descripcion', $reporte?->descripcion) }}</textarea>
    </div>

    <div class="col-md-6">
        <label for="fecha_hecho" class="form-label">Fecha del hecho</label>
        <input type="date" id="fecha_hecho" name="fecha_hecho" required
               max="{{ now()->toDateString() }}" min="{{ now()->subYear()->toDateString() }}"
               value="{{ old('fecha_hecho', $reporte?->fecha_hecho?->toDateString()) }}"
               class="form-control @error('fecha_hecho') is-invalid @enderror">
    </div>

    <div class="col-md-6">
        <label for="franja_horaria" class="form-label">Franja horaria</label>
        <select id="franja_horaria" name="franja_horaria" class="form-select @error('franja_horaria') is-invalid @enderror" required>
            <option value="">Selecciona...</option>
            @foreach($franjas as $clave => $etiqueta)
                <option value="{{ $clave }}" @selected(old('franja_horaria', $reporte?->franja_horaria) === $clave)>{{ $etiqueta }}</option>
            @endforeach
        </select>
    </div>

    <div class="col-12">
        <label class="form-label d-flex justify-content-between align-items-center">
            <span>Ubicación aproximada <span class="text-muted small">(toca el mapa o arrastra el marcador)</span></span>
            <button type="button" id="btn-mi-ubicacion" class="btn btn-sm btn-outline-secondary">Usar mi ubicación</button>
        </label>
        <div id="mapa-formulario" class="mapa-formulario border @error('latitud') border-danger @enderror"></div>
        <input type="hidden" id="latitud" name="latitud" value="{{ old('latitud', $reporte?->latitud) }}">
        <input type="hidden" id="longitud" name="longitud" value="{{ old('longitud', $reporte?->longitud) }}">
        <div class="form-text">En el mapa público solo se mostrará la zona (unos 100 m), nunca el punto exacto.</div>
    </div>

    <div class="col-12">
        <label for="direccion_referencia" class="form-label">Referencia <span class="text-muted small">(opcional)</span></label>
        <input type="text" id="direccion_referencia" name="direccion_referencia" maxlength="160"
               placeholder="Ej.: Jr. Real, a media cuadra del parque"
               value="{{ old('direccion_referencia', $reporte?->direccion_referencia) }}"
               class="form-control @error('direccion_referencia') is-invalid @enderror">
    </div>

    <div class="col-12">
        <label for="foto" class="form-label">Foto del lugar <span class="text-muted small">(opcional, JPG/PNG/WEBP, máx. 2 MB)</span></label>
        <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp"
               class="form-control @error('foto') is-invalid @enderror">
        @if($reporte?->foto_path)
            <div class="form-check mt-2">
                <input class="form-check-input" type="checkbox" id="quitar_foto" name="quitar_foto" value="1">
                <label class="form-check-label" for="quitar_foto">Quitar la foto actual</label>
            </div>
        @endif
    </div>

    <div class="col-md-6">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" role="switch" id="anonimo" name="anonimo" value="1"
                   @checked(old('anonimo', $reporte?->anonimo ?? true))>
            <label class="form-check-label" for="anonimo">Publicar de forma anónima</label>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" role="switch" id="denuncio_pnp" name="denuncio_pnp" value="1"
                   @checked(old('denuncio_pnp', $reporte?->denuncio_pnp ?? false))>
            <label class="form-check-label" for="denuncio_pnp">Ya presenté la denuncia en la PNP</label>
        </div>
    </div>

    @if($esNuevo)
        <div class="col-12">
            <div class="form-check">
                <input class="form-check-input @error('declaracion') is-invalid @enderror" type="checkbox"
                       id="declaracion" name="declaracion" value="1" @checked(old('declaracion'))>
                <label class="form-check-label" for="declaracion">
                    Declaro que la información es verdadera y que no incluye datos que identifiquen a otras personas.
                </label>
            </div>
        </div>
    @endif
</div>

@include('partials.leaflet')
@push('scripts')
<script>
    // Mapa del formulario: el usuario marca el lugar aproximado del hecho.
    (function () {
        const inputLat = document.getElementById('latitud');
        const inputLng = document.getElementById('longitud');
        const selectDistrito = document.getElementById('distrito_id');

        const tienePunto = inputLat.value !== '' && inputLng.value !== '';
        const inicio = tienePunto ? [parseFloat(inputLat.value), parseFloat(inputLng.value)] : HRS.centro;

        const mapa = L.map('mapa-formulario').setView(inicio, tienePunto ? 17 : HRS.zoom);
        HRS.capaBase().addTo(mapa);

        let marcador = null;

        function colocar(latlng) {
            const lat = latlng.lat.toFixed(7);
            const lng = latlng.lng.toFixed(7);
            inputLat.value = lat;
            inputLng.value = lng;

            if (marcador) {
                marcador.setLatLng(latlng);
            } else {
                marcador = L.marker(latlng, { draggable: true }).addTo(mapa);
                marcador.on('dragend', (e) => colocar(e.target.getLatLng()));
            }
        }

        if (tienePunto) {
            colocar(L.latLng(inicio));
        }

        mapa.on('click', (e) => colocar(e.latlng));

        // Al elegir un distrito, el mapa se centra en él.
        selectDistrito.addEventListener('change', () => {
            const opcion = selectDistrito.selectedOptions[0];
            if (opcion && opcion.dataset.lat) {
                mapa.setView([parseFloat(opcion.dataset.lat), parseFloat(opcion.dataset.lng)], 15);
            }
        });

        // Geolocalización del navegador (requiere permiso del usuario y HTTPS en producción).
        document.getElementById('btn-mi-ubicacion').addEventListener('click', () => {
            if (!navigator.geolocation) {
                alert('Tu navegador no permite obtener la ubicación.');
                return;
            }
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    const punto = L.latLng(pos.coords.latitude, pos.coords.longitude);
                    mapa.setView(punto, 17);
                    colocar(punto);
                },
                () => alert('No se pudo obtener tu ubicación. Márcala tocando el mapa.')
            );
        });
    })();
</script>
@endpush
