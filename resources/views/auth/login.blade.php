@extends('layouts.app_authentication')

@section('title', 'Login')

@section('content')
    <div class="login-box">
        <div class="card card-outline card-primary">
            {{-- El logo de la plantilla todavía no está en public/: se quita el <img> para no mostrar el icono roto --}}
            <div class="card-body">
                <p class="login-box-msg">Log In</p>

                {{-- novalidate: los mensajes los muestra jQuery Validation (public/js/auth.js).
                     El servidor sigue siendo la autoridad: vuelve a validar siempre y, si algo
                     falla, responde con $errors y con el email ya escrito en old('email'). --}}
                <form id="login-form" method="POST" action="{{ route('login') }}" novalidate>
                    @csrf

                    <div class="form-group mb-3">
                        <div class="input-group">
                            <input id="email" type="email" name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}" placeholder="Email"
                                required maxlength="255" autocomplete="email" autofocus>
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-envelope" aria-hidden="true"></span>
                                </div>
                            </div>
                        </div>
                        @error('email')
                            <span class="invalid-feedback d-block" data-server-error role="alert">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <div class="input-group">
                            <input id="password" type="password" name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Password"
                                required maxlength="255" autocomplete="current-password">
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-lock" aria-hidden="true"></span>
                                </div>
                            </div>
                            <div class="input-group-append">
                                @include('partials.password-toggle', ['target' => '#password'])
                            </div>
                        </div>
                        @error('password')
                            <span class="invalid-feedback d-block" data-server-error role="alert">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    {{-- "Remember me" lo lee el trait AuthenticatesUsers con $request->boolean('remember') --}}
                    <div class="row">
                        <div class="col-7">
                            <div class="icheck-primary">
                                <input type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label for="remember">Remember me</label>
                            </div>
                        </div>
                        @if (Route::has('password.request'))
                            <div class="col-5 text-right">
                                <a href="{{ route('password.request') }}" class="small">Forgot password?</a>
                            </div>
                        @endif
                    </div>

                    <button type="submit" class="btn btn-primary btn-block mt-3">Login</button>
                </form>

                <p class="mt-3 mb-0 text-center">
                    <a href="{{ route('register') }}">I don't have an account</a>
                </p>
            </div>
        </div>
    </div>
@endsection
