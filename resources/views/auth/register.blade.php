@extends('layouts.app_authentication')

@section('title', 'Register')

@section('content')
    <div class="register-box">
        <div class="card card-outline card-primary">
            {{-- El logo de la plantilla todavía no está en public/: se quita el <img> para no mostrar el icono roto --}}
            <div class="card-body">
                <p class="login-box-msg">Register</p>

                {{-- enctype es obligatorio para que la foto viaje; novalidate deja los
                     mensajes a jQuery Validation. El servidor valida otra vez: las reglas
                     de RegisterController siguen siendo la autoridad. --}}
                <form id="register-form" method="POST" action="{{ route('register') }}"
                    enctype="multipart/form-data" novalidate>
                    @csrf

                    <div class="form-group mb-3">
                        <div class="input-group">
                            <input id="name" type="text" name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name') }}" placeholder="Name"
                                required maxlength="255" autocomplete="name" autofocus>
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-user" aria-hidden="true"></span>
                                </div>
                            </div>
                        </div>
                        @error('name')
                            <span class="invalid-feedback d-block" data-server-error role="alert">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <div class="input-group">
                            <input id="email" type="email" name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}" placeholder="Email"
                                required maxlength="255" autocomplete="email">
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

                    {{-- Foto de perfil: opcional. El navegador no puede volver a rellenar
                         un <input type="file"> tras un error, así que si fallaba otra cosa
                         el usuario tendrá que elegirla de nuevo. --}}
                    <div class="form-group mb-3">
                        <div class="custom-file">
                            <input id="photo" type="file" name="photo"
                                class="custom-file-input @error('photo') is-invalid @enderror"
                                accept="image/png,image/jpeg,image/gif,image/webp,image/avif">
                            <label class="custom-file-label" for="photo">Profile picture (optional)</label>
                        </div>
                        <small class="form-text text-muted">JPG, PNG, GIF, WebP or AVIF · up to 2 MB.</small>
                        <div class="auth-photo-preview d-none mt-2">
                            <img src="" alt="Selected profile picture" class="rounded-circle">
                            <small class="text-muted"></small>
                        </div>
                        @error('photo')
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
                                required maxlength="255" autocomplete="new-password">
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-lock" aria-hidden="true"></span>
                                </div>
                            </div>
                            <div class="input-group-append">
                                @include('partials.password-toggle', ['target' => '#password'])
                            </div>
                        </div>

                        {{-- Medidor orientativo: no decide nada, la regla real es min:8 del servidor --}}
                        @include('partials.password-strength')

                        @error('password')
                            <span class="invalid-feedback d-block" data-server-error role="alert">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <div class="input-group">
                            <input id="password-confirm" type="password" name="password_confirmation"
                                class="form-control" placeholder="Confirm password"
                                required maxlength="255" autocomplete="new-password">
                            <div class="input-group-append">
                                <div class="input-group-text">
                                    <span class="fas fa-lock" aria-hidden="true"></span>
                                </div>
                            </div>
                            <div class="input-group-append">
                                @include('partials.password-toggle', ['target' => '#password-confirm'])
                            </div>
                        </div>
                        @error('password_confirmation')
                            <span class="invalid-feedback d-block" data-server-error role="alert">
                                {{ $message }}
                            </span>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary btn-block mt-3">Register</button>
                </form>

                <p class="mt-3 mb-0 text-center">
                    <a href="{{ route('login') }}">I already have an account</a>
                </p>
            </div>
        </div>
    </div>
@endsection
