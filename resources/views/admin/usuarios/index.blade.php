@extends('layouts.app')

@section('titulo', 'Usuarios')

@section('contenido')
<h1 class="h4 mb-3">Usuarios y roles</h1>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-8">
        <input type="search" name="buscar" value="{{ $buscar }}" class="form-control" placeholder="Buscar por nombre o correo" aria-label="Buscar">
    </div>
    <div class="col-md-4"><button class="btn btn-outline-dark w-100">Buscar</button></div>
</form>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light"><tr><th>Nombre</th><th class="d-none d-md-table-cell">Correo</th><th>Reportes</th><th>Rol</th></tr></thead>
            <tbody>
            @foreach($usuarios as $usuario)
                <tr>
                    <td>{{ $usuario->name }}</td>
                    <td class="d-none d-md-table-cell">{{ $usuario->email }}</td>
                    <td>{{ $usuario->reportes_count }}</td>
                    <td>
                        @if($usuario->is(auth()->user()))
                            <span class="badge text-bg-dark">{{ \App\Models\User::ROLES[$usuario->rol] }} (tú)</span>
                        @else
                            <form method="POST" action="{{ route('admin.usuarios.rol', $usuario) }}" class="d-flex gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="rol" class="form-select form-select-sm" aria-label="Rol de {{ $usuario->name }}">
                                    @foreach(\App\Models\User::ROLES as $clave => $etiqueta)
                                        <option value="{{ $clave }}" @selected($usuario->rol === $clave)>{{ $etiqueta }}</option>
                                    @endforeach
                                </select>
                                <button class="btn btn-sm btn-dark">Guardar</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $usuarios->links('pagination::bootstrap-5') }}</div>
@endsection
