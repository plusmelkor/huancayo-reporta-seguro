@extends('layouts.app')

@section('titulo', 'Crear cuenta')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-md-7 col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-1">Crear cuenta</h1>
                <p class="text-muted small">Solo pedimos los datos necesarios. Podrás reportar de forma anónima.</p>

                <form method="POST" action="{{ route('registro') }}" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">Nombre</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" maxlength="100"
                               class="form-control @error('name') is-invalid @enderror" required autocomplete="name">
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Correo electrónico</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" maxlength="150"
                               class="form-control @error('email') is-invalid @enderror" required autocomplete="email">
                    </div>

                    <div class="row">
                        <div class="col-sm-6 mb-3">
                            <label for="password" class="form-label">Contraseña</label>
                            <input type="password" id="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror" required autocomplete="new-password">
                            <div class="form-text">Mínimo 8 caracteres, con letras y números.</div>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label for="password_confirmation" class="form-label">Repite la contraseña</label>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                   class="form-control" required autocomplete="new-password">
                        </div>
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input @error('acepta_privacidad') is-invalid @enderror" type="checkbox"
                               id="acepta_privacidad" name="acepta_privacidad" value="1" @checked(old('acepta_privacidad'))>
                        <label class="form-check-label" for="acepta_privacidad">
                            He leído la <a href="{{ route('privacidad') }}" target="_blank">política de privacidad</a>
                            y autorizo el tratamiento de mis datos (Ley 29733).
                        </label>
                    </div>

                    <button type="submit" class="btn btn-warning w-100">Crear cuenta</button>
                </form>

                <p class="small text-center mt-3 mb-0">
                    ¿Ya tienes cuenta? <a href="{{ route('login') }}">Ingresa</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
