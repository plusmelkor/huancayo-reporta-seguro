@extends('layouts.app')

@section('titulo', 'Categorías')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Categorías de delito</h1>
    <a href="{{ route('admin.categorias.create') }}" class="btn btn-dark">+ Nueva categoría</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light"><tr><th>Nombre</th><th class="d-none d-md-table-cell">Descripción</th><th>Reportes</th><th>Estado</th><th class="text-end">Acciones</th></tr></thead>
            <tbody>
            @foreach($categorias as $categoria)
                <tr>
                    <td><span class="leyenda-color" style="background: {{ $categoria->color }}"></span>{{ $categoria->nombre }}</td>
                    <td class="d-none d-md-table-cell small text-muted">{{ $categoria->descripcion }}</td>
                    <td>{{ $categoria->reportes_count }}</td>
                    <td>{!! $categoria->activo ? '<span class="badge text-bg-success">Activa</span>' : '<span class="badge text-bg-secondary">Inactiva</span>' !!}</td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.categorias.edit', $categoria) }}" class="btn btn-sm btn-outline-secondary">Editar</a>
                        <form method="POST" action="{{ route('admin.categorias.destroy', $categoria) }}" class="d-inline"
                              onsubmit="return confirm('¿Eliminar esta categoría?');">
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
<div class="mt-3">{{ $categorias->links('pagination::bootstrap-5') }}</div>
@endsection
