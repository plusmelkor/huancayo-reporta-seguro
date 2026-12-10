@extends('layouts.app')

@section('titulo', 'Estadísticas')

@section('contenido')
<h1 class="h4 mb-1">Estadísticas</h1>
<p class="text-muted small">Calculadas solo con reportes verificados o atendidos. Se presentan por distrito y franja horaria, sin calificar barrios.</p>

<div class="row g-3 mb-3">
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Reportes verificados</div>
            <div class="display-6 fw-semibold">{{ $total }}</div>
        </div></div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
            <div class="text-muted small">Víctimas que ya denunciaron</div>
            <div class="display-6 fw-semibold">{{ $total > 0 ? round($denunciados * 100 / $total) : 0 }} %</div>
        </div></div>
    </div>
</div>

@php
    /** Barra horizontal simple hecha con Bootstrap (sin librerías de gráficos). */
    $barra = function (int $valor, int $maximo) {
        return $maximo > 0 ? round($valor * 100 / $maximo) : 0;
    };
@endphp

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100"><div class="card-body">
            <h2 class="h6">Por tipo de delito</h2>
            @php $max = (int) $porCategoria->max('total'); @endphp
            @forelse($porCategoria as $fila)
                <div class="mb-2">
                    <div class="d-flex justify-content-between small">
                        <span><span class="leyenda-color" style="background: {{ $fila->color }}"></span>{{ $fila->nombre }}</span>
                        <strong>{{ $fila->total }}</strong>
                    </div>
                    <div class="progress" role="progressbar" aria-label="{{ $fila->nombre }}" aria-valuenow="{{ $fila->total }}" aria-valuemin="0" aria-valuemax="{{ $max }}" style="height: .6rem">
                        <div class="progress-bar" style="width: {{ $barra((int) $fila->total, $max) }}%; background: {{ $fila->color }}"></div>
                    </div>
                </div>
            @empty
                <p class="text-muted mb-0">Sin datos todavía.</p>
            @endforelse
        </div></div>
    </div>

    <div class="col-lg-6">
        <div class="card border-0 shadow-sm mb-3"><div class="card-body">
            <h2 class="h6">Por franja horaria</h2>
            @php $max = (int) $porFranja->max('total'); @endphp
            @foreach($porFranja as $fila)
                <div class="mb-2">
                    <div class="d-flex justify-content-between small"><span>{{ $fila['nombre'] }}</span><strong>{{ $fila['total'] }}</strong></div>
                    <div class="progress" role="progressbar" aria-label="{{ $fila['nombre'] }}" aria-valuenow="{{ $fila['total'] }}" aria-valuemin="0" aria-valuemax="{{ $max }}" style="height: .6rem">
                        <div class="progress-bar bg-dark" style="width: {{ $barra($fila['total'], $max) }}%"></div>
                    </div>
                </div>
            @endforeach
        </div></div>

        <div class="card border-0 shadow-sm"><div class="card-body">
            <h2 class="h6">Por distrito</h2>
            @php $max = (int) $porDistrito->max('total'); @endphp
            @forelse($porDistrito as $fila)
                <div class="mb-2">
                    <div class="d-flex justify-content-between small"><span>{{ $fila->nombre }}</span><strong>{{ $fila->total }}</strong></div>
                    <div class="progress" role="progressbar" aria-label="{{ $fila->nombre }}" aria-valuenow="{{ $fila->total }}" aria-valuemin="0" aria-valuemax="{{ $max }}" style="height: .6rem">
                        <div class="progress-bar bg-warning" style="width: {{ $barra((int) $fila->total, $max) }}%"></div>
                    </div>
                </div>
            @empty
                <p class="text-muted mb-0">Sin datos todavía.</p>
            @endforelse
        </div></div>
    </div>
</div>
@endsection
