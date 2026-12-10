@extends('layouts.app')

@section('titulo', 'Acceso no permitido')

@section('contenido')
<div class="text-center py-5">
    <h1 class="display-6">Acceso no permitido</h1>
    <p class="text-muted">No tienes permiso para ver esta página o realizar esta acción.</p>
    <a href="{{ route('inicio') }}" class="btn btn-dark">Volver al inicio</a>
</div>
@endsection
