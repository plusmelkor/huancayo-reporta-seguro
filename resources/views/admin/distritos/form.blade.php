@extends('layouts.app')

@section('titulo', $distrito->exists ? 'Editar distrito' : 'Nuevo distrito')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h1 class="h5 mb-3">{{ $distrito->exists ? 'Editar distrito' : 'Nuevo distrito' }}</h1>

                <form method="POST" action="{{ $distrito->exists ? route('admin.distritos.update', $distrito) : route('admin.distritos.store') }}" novalidate>
                    @csrf
                    @if($distrito->exists) @method('PUT') @endif

                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" id="nombre" name="nombre" maxlength="80" required
                               value="{{ old('nombre', $distrito->nombre) }}" class="form-control @error('nombre') is-invalid @enderror">
                    </div>
                    <div class="mb-3">
                        <label for="provincia" class="form-label">Provincia</label>
                        <input type="text" id="provincia" name="provincia" maxlength="80" required
                               value="{{ old('provincia', $distrito->provincia) }}" class="form-control @error('provincia') is-invalid @enderror">
                    </div>
                    <div class="row">
                        <div class="col-6 mb-3">
                            <label for="latitud" class="form-label">Latitud del centro</label>
                            <input type="number" step="0.0000001" id="latitud" name="latitud" required
                                   value="{{ old('latitud', $distrito->latitud) }}" class="form-control @error('latitud') is-invalid @enderror">
                        </div>
                        <div class="col-6 mb-3">
                            <label for="longitud" class="form-label">Longitud del centro</label>
                            <input type="number" step="0.0000001" id="longitud" name="longitud" required
                                   value="{{ old('longitud', $distrito->longitud) }}" class="form-control @error('longitud') is-invalid @enderror">
                        </div>
                    </div>
                    <div class="form-check form-switch mb-4">
                        <input class="form-check-input" type="checkbox" role="switch" id="activo" name="activo" value="1"
                               @checked(old('activo', $distrito->activo))>
                        <label class="form-check-label" for="activo">Activo</label>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.distritos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-dark">Guardar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
