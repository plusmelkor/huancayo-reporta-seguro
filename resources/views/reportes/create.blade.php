@extends('layouts.app')

@section('titulo', 'Nuevo reporte')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-3">Reportar un hecho</h1>

                {{-- enctype multipart: necesario para enviar la foto --}}
                <form method="POST" action="{{ route('reportes.store') }}" enctype="multipart/form-data" novalidate>
                    @csrf
                    @include('reportes._form')

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <a href="{{ route('reportes.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                        <button type="submit" class="btn btn-warning">Enviar reporte</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
