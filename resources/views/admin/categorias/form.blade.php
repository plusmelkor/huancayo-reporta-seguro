@extends('layouts.app')

@section('titulo', $categoria->exists ? 'Editar categoría' : 'Nueva categoría')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h1 class="h5 mb-3">{{ $categoria->exists ? 'Editar categoría' : 'Nueva categoría' }}</h1>

                <form method="POST" action="{{ $categoria->exists ? route('admin.categorias.update', $categoria) : route('admin.categorias.store') }}" novalidate>
                    @csrf
                    @if($categoria->exists) @method('PUT') @endif

                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" id="nombre" name="nombre" maxlength="80" required
                               value="{{ old('nombre', $categoria->nombre) }}" class="form-control @error('nombre') is-invalid @enderror">
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <input type="text" id="descripcion" name="descripcion" maxlength="255"
                               value="{{ old('descripcion', $categoria->descripcion) }}" class="form-control @error('descripcion') is-invalid @enderror">
                    </div>
                    <div class="mb-3">
                        <label for="color" class="form-label">Color en el mapa</label>
                        <input type="color" id="color" name="color" value="{{ old('color', $categoria->color) }}"
                               class="form-control form-control-color @error('color') is-invalid @enderror">
                    </div>
                    <div class="form-check form-switch mb-4">
                        <input class="form-check-input" type="checkbox" role="switch" id="activo" name="activo" value="1"
                               @checked(old('activo', $categoria->activo))>
                        <label class="form-check-label" for="activo">Activa (aparece en el formulario de reporte)</label>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.categorias.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-dark">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
