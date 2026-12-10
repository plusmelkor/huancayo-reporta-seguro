@extends('layouts.app')

@section('titulo', 'Mis reportes')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Mis reportes</h1>
    <a href="{{ route('reportes.create') }}" class="btn btn-warning">+ Nuevo reporte</a>
</div>

@if($reportes->isEmpty())
    <div class="card border-0 shadow-sm">
        <div class="card-body text-center text-muted py-5">
            Aún no has registrado reportes.
        </div>
    </div>
@else
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Título</th>
                        <th class="d-none d-md-table-cell">Tipo</th>
                        <th class="d-none d-md-table-cell">Distrito</th>
                        <th>Fecha</th>
                        <th>Estado</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($reportes as $reporte)
                    <tr>
                        <td>{{ $reporte->id }}</td>
                        <td>{{ $reporte->titulo }}</td>
                        <td class="d-none d-md-table-cell">{{ $reporte->categoria->nombre }}</td>
                        <td class="d-none d-md-table-cell">{{ $reporte->distrito->nombre }}</td>
                        <td>{{ $reporte->fecha_hecho->format('d/m/Y') }}</td>
                        <td><span class="badge text-bg-{{ $reporte->colorEstado() }}">{{ $reporte->etiquetaEstado() }}</span></td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('reportes.show', $reporte) }}" class="btn btn-sm btn-outline-dark">Ver</a>
                            @can('update', $reporte)
                                <a href="{{ route('reportes.edit', $reporte) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                            @endcan
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $reportes->links('pagination::bootstrap-5') }}</div>
@endif
@endsection
