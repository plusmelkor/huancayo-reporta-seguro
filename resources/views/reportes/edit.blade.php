@extends('layouts.app')

@section('titulo', 'Editar reporte')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-1">Editar reporte #{{ $reporte->id }}</h1>
                <p class="text-muted small">Puedes editarlo mientras siga pendiente de revisión.</p>

                <form method="POST" action="{{ route('reportes.update', $reporte) }}" enctype="multipart/form-data" novalidate>
                    @csrf
                    @method('PUT')
                    @include('reportes._form', ['reporte' => $reporte])

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('reportes.show', $reporte) }}" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-warning">Guardar cambios</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
