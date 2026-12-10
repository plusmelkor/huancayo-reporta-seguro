{{-- Leaflet 1.9.4 (licencia BSD-2-Clause). Mapas de OpenStreetMap (datos ODbL). --}}
@push('estilos')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
@endpush
@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script>
        // Configuración común de los mapas de la aplicación.
        window.HRS = {
            centro: [-12.0686, -75.2103], // Plaza Constitución, Huancayo
            zoom: 14,
            capaBase: function () {
                return L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">colaboradores de OpenStreetMap</a>'
                });
            }
        };
    </script>
@endpush
