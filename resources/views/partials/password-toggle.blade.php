{{--
    Botón para mostrar / ocultar la contraseña.
    Necesita la variable $target con el selector del campo:
    @include('partials.password-toggle', ['target' => '#password'])
    La lógica está en public/js/auth.js (bloque 2).
--}}
<button type="button" class="btn btn-outline-secondary btn-toggle-password"
    data-password-for="{{ $target }}"
    aria-label="Show password" title="Show password">
    <span class="fas fa-eye" aria-hidden="true"></span>
</button>
