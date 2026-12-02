@extends('layouts.app_authentication')

@section('title', 'Welcome')

@section('content')
    <div class="login-box">
        <div class="card card-outline card-primary">
            <div class="card-body text-center">
                {{-- En escritorio la ilustración vive en el panel izquierdo; aquí va
                     una copia pequeña para que en móvil no se pierda la identidad --}}
                <div class="auth-art-sm d-lg-none mx-auto mb-3">
                    @include('partials.auth-vinyl', ['sufijo' => 'welcome'])
                </div>

                <h1 class="h4 font-weight-bold mb-2">Welcome to {{ $appName }}</h1>
                <p class="text-muted mb-4">Your music, organized.</p>

                <a href="{{ route('register') }}" class="btn btn-primary btn-block mb-2">
                    <i class="fas fa-user-plus mr-1" aria-hidden="true"></i> Sign up
                </a>
                <a href="{{ route('login') }}" class="btn btn-outline-primary btn-block">
                    <i class="fas fa-sign-in-alt mr-1" aria-hidden="true"></i> Log in
                </a>
            </div>
        </div>
    </div>
@endsection
