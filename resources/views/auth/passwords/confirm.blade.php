@extends('layouts.app_authentication')

@section('title', 'Confirm Password')

@section('content')
    <div class="login-box">
        <div class="card card-outline card-primary">
            <div class="card-body">
                <p class="login-box-msg">Confirm your password</p>

                <p class="text-muted text-center small mb-4">
                    Please confirm your password before continuing.
                </p>

                <form id="confirm-form" method="POST" action="{{ route('password.confirm') }}" novalidate>
                    @csrf

                    <div class="form-group mb-3">
                        <div class="input-group">
                            <input id="password" type="password" name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Password"
                                required maxlength="255" autocomplete="current-password" autofocus>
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

                    <button type="submit" class="btn btn-primary btn-block mt-3">Confirm</button>
                </form>

                @if (Route::has('password.request'))
                    <p class="mt-3 mb-0 text-center">
                        <a href="{{ route('password.request') }}">Forgot your password?</a>
                    </p>
                @endif
            </div>
        </div>
    </div>
@endsection
