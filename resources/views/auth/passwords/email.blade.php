@extends('layouts.app_authentication')

@section('title', 'Forgot Password')

@section('content')
    <div class="login-box">
        <div class="card card-outline card-primary">
            <div class="card-body">
                <p class="login-box-msg">Forgot your password?</p>

                <p class="text-muted text-center small mb-4">
                    Enter the email of your account and we will send you a link to choose a new password.
                </p>

                {{-- El aviso de "link sent" (session('status')) lo muestra el toast del layout. --}}
                <form id="forgot-form" method="POST" action="{{ route('password.email') }}" novalidate>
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

                    <button type="submit" class="btn btn-primary btn-block mt-3">Send reset link</button>
                </form>

                <p class="mt-3 mb-0 text-center">
                    <a href="{{ route('login') }}">Back to log in</a>
                </p>
            </div>
        </div>
    </div>
@endsection
