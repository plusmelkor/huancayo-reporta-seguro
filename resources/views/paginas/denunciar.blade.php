@extends('layouts.app')

@section('titulo', 'Cómo denunciar')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <h1 class="h4">Cómo denunciar un delito</h1>
        <p class="lead">Tu reporte en esta plataforma ayuda a identificar zonas de riesgo, pero <strong>no es una denuncia policial</strong>. Para que el hecho se investigue, debes formalizarlo ante la Policía Nacional del Perú.</p>

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <h2 class="h6">Si el hecho está ocurriendo o hay heridos</h2>
                <p class="mb-0">Llama a la <strong>Central de Emergencias de la PNP: 105</strong> (gratuita, desde cualquier teléfono).</p>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <h2 class="h6">Para presentar la denuncia</h2>
                <ol class="mb-0">
                    <li>Acude a la comisaría más cercana al lugar del hecho con tu DNI.</li>
                    <li>Relata qué pasó, dónde, cuándo y qué te sustrajeron. Lleva fotos, boletas o el número IMEI si te robaron el celular.</li>
                    <li>Pide una copia de la denuncia: la necesitarás para trámites (bloqueo de equipo, duplicado de documentos, seguros).</li>
                </ol>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body">
                <h2 class="h6">Si te robaron el celular</h2>
                <ul class="mb-0">
                    <li>Solicita a tu operadora el bloqueo del equipo y la reposición del chip.</li>
                    <li>Cambia las contraseñas de tu correo, redes sociales y aplicaciones bancarias.</li>
                </ul>
            </div>
        </div>

        @auth
            <p>Después de denunciar, puedes editar tu reporte (mientras esté pendiente) y marcar «Ya presenté la denuncia en la PNP».</p>
        @endauth
    </div>
</div>
@endsection
