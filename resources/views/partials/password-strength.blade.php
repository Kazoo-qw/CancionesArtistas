{{--
    Medidor orientativo de la contraseña del campo #password.
    No valida nada: la regla real es la del servidor (min:8).
    Lo mueve public/js/auth.js (bloque 3); solo puede haber uno por página.
--}}
<div class="auth-strength mt-2">
    <div class="progress">
        <div id="password-strength-bar" class="progress-bar bg-danger"
            role="progressbar" style="width: 0%"
            aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
    </div>
    <small id="password-strength-text" class="text-muted">At least 8 characters.</small>
</div>
