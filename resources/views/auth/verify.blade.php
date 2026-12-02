{{--
    Aviso de verificación de correo.
    OJO: hoy esta vista es INALCANZABLE (Auth::routes() no se registra con
    ['verify' => true] y MustVerifyEmail está comentado en User). Se deja con el
    mismo layout para cuando se active, y sin route('verification.resend')
    obligatorio: si esa ruta no existe, el formulario simplemente no se pinta.
--}}
@extends('layouts.app_authentication')

@section('title', 'Verify Email')

@section('content')
    <div class="login-box">
        <div class="card card-outline card-primary">
            <div class="card-body text-center">
                <p class="login-box-msg">Verify your email</p>

                <p class="text-muted small mb-4">
                    Before continuing, please check your email for the verification link.
                </p>

                @if (Route::has('verification.resend'))
                    <p class="text-muted small mb-3">If you did not receive it,</p>
                    <form method="POST" action="{{ route('verification.resend') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-primary btn-block">Request another link</button>
                    </form>
                @endif

                <p class="mt-3 mb-0 text-center">
                    <a href="{{ route('login') }}">Back to log in</a>
                </p>
            </div>
        </div>
    </div>
@endsection
