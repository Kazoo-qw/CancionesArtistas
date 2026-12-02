{{--
    Convierte en toasts los mensajes que vienen del servidor:
      - session('status')  → lo usa laravel/ui al enviar el correo de recuperación
      - session('exito')   → mensajes de éxito del panel
      - session('error')   → mensajes de error del panel
      - $errors            → errores de validación
    Los datos salen como JSON con @json (nunca concatenados a mano) y los
    pinta public/js/auth.js con Toastr.
--}}
@php
    // Cada entrada del arreglo es ['type' => 'success|error|info', 'message' => 'texto'].
    $toasts = [];

    if (session('status')) {
        $toasts[] = ['type' => 'success', 'message' => session('status')];
    }

    if (session('exito')) {
        $toasts[] = ['type' => 'success', 'message' => session('exito')];
    }

    if (session('error')) {
        $toasts[] = ['type' => 'error', 'message' => session('error')];
    }

    // $errors lo comparte el middleware web; se comprueba por si la vista se
    // renderiza sin petición (pruebas o vistas previas) y la variable no existe.
    $mensajesError = isset($errors) ? $errors->all() : [];

    foreach ($mensajesError as $mensaje) {
        $toasts[] = ['type' => 'error', 'message' => $mensaje];
    }
@endphp

@if (count($toasts) > 0)
    <script type="application/json" id="flash-data">@json($toasts)</script>
@endif
