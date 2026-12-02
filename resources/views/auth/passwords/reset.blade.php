@extends('layouts.app_authentication')

@section('title', 'Reset Password')

@section('content')
    <div class="login-box">
        <div class="card card-outline card-primary">
            <div class="card-body">
                <p class="login-box-msg">Choose a new password</p>

                {{-- El action correcto es password.update (POST /password/reset):
                     password.request es solo el formulario que pide el enlace. --}}
                <form id="reset-form" method="POST" action="{{ route('password.update') }}" novalidate>
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">

                    <div class="form-group mb-3">
                        <div class="input-group">
                            <input id="email" type="email" name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email', $email) }}" placeholder="Email"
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
                                placeholder="New password"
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
                                class="form-control" placeholder="Confirm the new password"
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

                    <button type="submit" class="btn btn-primary btn-block mt-3">Reset password</button>
                </form>

                <p class="mt-3 mb-0 text-center">
                    <a href="{{ route('login') }}">Back to log in</a>
                </p>
            </div>
        </div>
    </div>
@endsection
