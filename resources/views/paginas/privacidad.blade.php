@extends('layouts.app')

@section('titulo', 'Política de privacidad')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <h1 class="h4">Política de privacidad</h1>
        <p class="text-muted small">Proyecto académico. Tratamiento de datos conforme a la Ley N.º 29733, Ley de Protección de Datos Personales.</p>

        <h2 class="h6 mt-4">Qué datos recopilamos</h2>
        <ul>
            <li>Para la cuenta: nombre, correo electrónico y contraseña (guardada cifrada).</li>
            <li>Para cada reporte: tipo de delito, distrito, fecha, franja horaria, ubicación aproximada, descripción y, si la subes, una foto del lugar.</li>
        </ul>

        <h2 class="h6 mt-4">Para qué los usamos</h2>
        <p>Solo para publicar un mapa y estadísticas de zonas de riesgo y para que la moderación verifique los reportes. No vendemos ni cedemos tus datos.</p>

        <h2 class="h6 mt-4">Qué se publica</h2>
        <ul>
            <li>Únicamente reportes verificados por un moderador.</li>
            <li>La ubicación redondeada a unos 100 metros, nunca el punto exacto.</li>
            <li>Tu nombre no se publica si eliges el anonimato (opción activada por defecto).</li>
            <li>No se publican nombres ni imágenes de presuntos autores.</li>
        </ul>

        <h2 class="h6 mt-4">Tus derechos</h2>
        <p>Puedes editar o eliminar tus reportes mientras estén pendientes y solicitar la eliminación de tu cuenta al administrador.</p>
    </div>
</div>
@endsection
