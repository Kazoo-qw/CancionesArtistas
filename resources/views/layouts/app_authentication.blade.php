<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>@hasSection('title')@yield('title') — @endif{{ $appName }}</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="{{ asset('backend/plugins/fontawesome-free/css/all.min.css') }}">
  <!-- icheck bootstrap -->
  <link rel="stylesheet" href="{{ asset('backend/plugins/icheck-bootstrap/icheck-bootstrap.min.css') }}">
  <!-- Toastr (avisos flotantes) -->
  <link rel="stylesheet" href="{{ asset('backend/plugins/toastr/toastr.min.css') }}">
  <!-- Theme style (AdminLTE 3) -->
  <link rel="stylesheet" href="{{ asset('backend/dist/css/adminlte.min.css') }}">
  <!-- Estilos propios de las pantallas de invitado -->
  <link rel="stylesheet" href="{{ asset('css/auth.css') }}">

  @stack('css')

</head>

<body class="hold-transition auth-page">
    {{-- Pantalla dividida: ilustración a la izquierda (oculta en móvil) y formulario a la derecha --}}
    <div class="auth-split">
        @include('partials.auth-illustration')

        <main class="auth-panel">
            @yield('content')
        </main>
    </div>

    {{-- Mensajes del servidor convertidos en toasts: los datos van como JSON --}}
    @include('partials.toasts')

    <!-- jQuery -->
    <script src="{{ asset('backend/plugins/jquery/jquery.min.js') }}"></script>
    <!-- jquery-validation: validación en el navegador (mensajes en inglés, sin localization) -->
    <script src="{{ asset('backend/plugins/jquery-validation/jquery.validate.min.js') }}"></script>
    <!-- Bootstrap 4 -->
    <script src="{{ asset('backend/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <!-- Toastr (necesita jQuery) -->
    <script src="{{ asset('backend/plugins/toastr/toastr.min.js') }}"></script>
    <!-- AdminLTE App -->
    <script src="{{ asset('backend/dist/js/adminlte.min.js') }}"></script>
    <!-- JS propio de las pantallas de invitado -->
    <script src="{{ asset('js/auth.js') }}"></script>

    @stack('scripts')

</body>
</html>
