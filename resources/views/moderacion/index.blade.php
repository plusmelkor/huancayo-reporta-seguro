@extends('layouts.app')

@section('titulo', 'Moderación')

@section('contenido')
<h1 class="h4 mb-3">Moderación de reportes</h1>

<ul class="nav nav-pills mb-3 flex-wrap">
    @foreach(\App\Models\Reporte::ESTADOS as $clave => $etiqueta)
        <li class="nav-item">
            <a class="nav-link @if($estado === $clave) active @endif"
               href="{{ route('moderacion.index', ['estado' => $clave]) }}">
                {{ $etiqueta }} <span class="badge text-bg-light">{{ $conteos[$clave] ?? 0 }}</span>
            </a>
        </li>
    @endforeach
</ul>

<form method="GET" class="row g-2 mb-3">
    <input type="hidden" name="estado" value="{{ $estado }}">
    <div class="col-md-4">
        <select name="distrito_id" class="form-select" aria-label="Distrito">
            <option value="">Todos los distritos</option>
            @foreach($distritos as $distrito)
                <option value="{{ $distrito->id }}" @selected(request('distrito_id') == $distrito->id)>{{ $distrito->nombre }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4">
        <select name="categoria_id" class="form-select" aria-label="Tipo de delito">
            <option value="">Todos los tipos</option>
            @foreach($categorias as $categoria)
                <option value="{{ $categoria->id }}" @selected(request('categoria_id') == $categoria->id)>{{ $categoria->nombre }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-4"><button class="btn btn-outline-dark w-100">Filtrar</button></div>
</form>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>#</th><th>Título</th><th class="d-none d-md-table-cell">Tipo</th><th class="d-none d-md-table-cell">Distrito</th><th>Recibido</th><th></th></tr>
            </thead>
            <tbody>
            @forelse($reportes as $reporte)
                <tr>
                    <td>{{ $reporte->id }}</td>
                    <td>{{ $reporte->titulo }}</td>
                    <td class="d-none d-md-table-cell">{{ $reporte->categoria->nombre }}</td>
                    <td class="d-none d-md-table-cell">{{ $reporte->distrito->nombre }}</td>
                    <td class="small">{{ $reporte->created_at->diffForHumans() }}</td>
                    <td class="text-end"><a href="{{ route('moderacion.show', $reporte) }}" class="btn btn-sm btn-dark">Revisar</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No hay reportes en este estado.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $reportes->links('pagination::bootstrap-5') }}</div>
@endsection
