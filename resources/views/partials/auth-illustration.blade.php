{{--
    Panel decorativo de las pantallas de invitado: marca, ilustración y eslogan.
    Es la mitad izquierda de la pantalla dividida; en móvil queda oculta por CSS
    (en la portada se compensa con una copia pequeña dentro de la tarjeta).
--}}
<aside class="auth-visual">
    <a href="{{ route('welcome') }}" class="auth-visual__brand">
        <i class="fas fa-compact-disc" aria-hidden="true"></i>
        <span>{{ $appName }}</span>
    </a>

    <div class="auth-visual__art">
        @include('partials.auth-vinyl')
    </div>

    <p class="auth-visual__tagline">Your music, organized.</p>
</aside>
