@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')
<div class="p-4 p-md-5 mb-4 bg-white rounded-3 shadow-sm">
    <h1 class="display-6 fw-semibold">Reporta. Infórmate. Cuídate.</h1>
    <p class="lead col-lg-9">
        Huancayo Reporta Seguro reúne los reportes de vecinos sobre delitos en la vía pública
        de Huancayo, El Tambo y Chilca, para que todos sepamos qué zonas y horarios requieren
        más cuidado.
    </p>
    <div class="d-flex flex-wrap gap-2">
        @auth
            <a href="{{ route('reportes.create') }}" class="btn btn-warning btn-lg">Reportar un hecho</a>
        @else
            <a href="{{ route('registro') }}" class="btn btn-warning btn-lg">Crear cuenta y reportar</a>
        @endauth
        <a href="{{ route('mapa') }}" class="btn btn-outline-dark btn-lg">Ver el mapa</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body">
                <h2 class="h6 text-muted">Reportes verificados</h2>
                <p class="display-6 fw-semibold mb-0">{{ $totalPublicos }}</p>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card h-100 border-0 shadow-sm">
            <div class="card-body">
                <h2 class="h6 text-muted">Cómo funciona</h2>
                <ol class="mb-0">
                    <li>Reportas el hecho: tipo, lugar aproximado, fecha y franja horaria.</li>
                    <li>Un moderador lo revisa para evitar información falsa o datos de personas.</li>
                    <li>Se publica en el mapa con ubicación aproximada y sin tu nombre si eliges el anonimato.</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h2 class="h5">Últimos reportes verificados</h2>
        @forelse($ultimos as $reporte)
            <div class="d-flex justify-content-between border-bottom py-2">
                <div>
                    <span class="leyenda-color" style="background: {{ $reporte->categoria->color }}"></span>
                    <strong>{{ $reporte->categoria->nombre }}</strong> · {{ $reporte->distrito->nombre }}
                    <div class="small text-muted">{{ $reporte->etiquetaFranja() }}</div>
                </div>
                <span class="small text-muted">{{ $reporte->fecha_hecho->format('d/m/Y') }}</span>
            </div>
        @empty
            <p class="text-muted mb-0">Todavía no hay reportes verificados.</p>
        @endforelse
    </div>
</div>
@endsection
