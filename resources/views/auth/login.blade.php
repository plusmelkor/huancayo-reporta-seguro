@extends('layouts.app')

@section('titulo', 'Ingresar')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-3">Ingresar</h1>

                <form method="POST" action="{{ route('login') }}" novalidate>
                    @csrf {{-- token contra ataques CSRF --}}

                    <div class="mb-3">
                        <label for="email" class="form-label">Correo electrónico</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror" required autofocus autocomplete="email">
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña</label>
                        <input type="password" id="password" name="password"
                               class="form-control @error('password') is-invalid @enderror" required autocomplete="current-password">
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="recordar" name="recordar" value="1">
                        <label class="form-check-label" for="recordar">Mantener la sesión iniciada</label>
                    </div>

                    <button type="submit" class="btn btn-dark w-100">Ingresar</button>
                </form>

                <p class="small text-center mt-3 mb-0">
                    ¿No tienes cuenta? <a href="{{ route('registro') }}">Regístrate</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
