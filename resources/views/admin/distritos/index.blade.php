@extends('layouts.app')

@section('titulo', 'Distritos')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Distritos</h1>
    <a href="{{ route('admin.distritos.create') }}" class="btn btn-dark">+ Nuevo distrito</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light"><tr><th>Nombre</th><th>Provincia</th><th class="d-none d-md-table-cell">Centro (lat, lng)</th><th>Reportes</th><th>Estado</th><th class="text-end">Acciones</th></tr></thead>
            <tbody>
            @foreach($distritos as $distrito)
                <tr>
                    <td>{{ $distrito->nombre }}</td>
                    <td>{{ $distrito->provincia }}</td>
                    <td class="d-none d-md-table-cell small">{{ $distrito->latitud }}, {{ $distrito->longitud }}</td>
                    <td>{{ $distrito->reportes_count }}</td>
                    <td>{!! $distrito->activo ? '<span class="badge text-bg-success">Activo</span>' : '<span class="badge text-bg-secondary">Inactivo</span>' !!}</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.distritos.edit', $distrito) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                        <form method="POST" action="{{ route('admin.distritos.destroy', $distrito) }}" class="d-inline"
                              onsubmit="return confirm('¿Eliminar este distrito?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $distritos->links('pagination::bootstrap-5') }}</div>
@endsection
