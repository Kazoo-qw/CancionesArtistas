/*
 * JavaScript propio de las pantallas de invitado.
 * Se carga SOLO desde layouts/app_authentication.blade.php con
 * asset('js/auth.js'), después de jQuery, Toastr y jquery-validation.
 *
 * Contiene cinco cosas, en este orden:
 *   1. Mensajes del servidor (flash y errores) convertidos en toasts.
 *   2. Botón para mostrar / ocultar la contraseña.
 *   3. Medidor orientativo de la contraseña (registro).
 *   4. Vista previa de la foto de perfil (registro).
 *   5. Validación en el navegador de los formularios de invitado.
 *
 * La validación de aquí es solo comodidad: la autoridad sigue siendo el
 * servidor, que vuelve a validar todo. Los datos del servidor llegan
 * SIEMPRE como JSON (directiva @json en partials/toasts.blade.php).
 */
(function ($) {
    'use strict';

    /* ------------------------------------------------------------------
     * 1. Flash y errores → Toastr
     * ------------------------------------------------------------------ */

    function iniciarToasts() {
        var contenedor = document.getElementById('flash-data');

        // Sin mensajes, o sin Toastr cargado, no hay nada que hacer.
        if (!contenedor || typeof toastr === 'undefined') {
            return;
        }

        var mensajes;

        try {
            mensajes = JSON.parse(contenedor.textContent);
        } catch (error) {
            // Si el JSON llegara roto, preferimos no romper la página.
            return;
        }

        toastr.options = {
            closeButton: true,
            progressBar: true,
            newestOnTop: true,
            positionClass: 'toast-top-right',
            timeOut: 5000
        };

        mensajes.forEach(function (mensaje) {
            var tipo = mensaje.type || 'info';

            if (typeof toastr[tipo] === 'function') {
                toastr[tipo](mensaje.message);
            } else {
                toastr.info(mensaje.message);
            }
        });
    }

    /* ------------------------------------------------------------------
     * 2. Mostrar / ocultar la contraseña
     * El botón dice a qué campo apunta con data-password-for="#id".
     * ------------------------------------------------------------------ */

    function iniciarBotonPassword() {
        $(document).on('click', '[data-password-for]', function () {
            var $boton = $(this);
            var $campo = $($boton.attr('data-password-for'));

            if (!$campo.length) {
                return;
            }

            var oculta = $campo.attr('type') === 'password';
            var etiqueta = oculta ? 'Hide password' : 'Show password';

            $campo.attr('type', oculta ? 'text' : 'password');
            $boton.attr('aria-label', etiqueta).attr('title', etiqueta);
            $boton.find('i')
                .toggleClass('fa-eye', !oculta)
                .toggleClass('fa-eye-slash', oculta);

            $campo.trigger('focus');
        });
    }

    /* ------------------------------------------------------------------
     * 3. Medidor orientativo de la contraseña (solo en el registro)
     * No valida nada: informa. La regla real es min:8 del servidor.
     * ------------------------------------------------------------------ */

    // Estados del medidor: ancho de la barra, color y texto.
    var ESTADOS_PASSWORD = [
        { ancho: 0, clase: 'bg-danger', texto: 'At least 8 characters.' },
        { ancho: 25, clase: 'bg-danger', texto: 'Weak password' },
        { ancho: 50, clase: 'bg-warning', texto: 'Fair password' },
        { ancho: 75, clase: 'bg-info', texto: 'Good password' },
        { ancho: 100, clase: 'bg-success', texto: 'Strong password' }
    ];

    // De 0 a 5 puntos según longitud y variedad de caracteres.
    function puntuarPassword(valor) {
        var puntos = 0;

        if (valor.length >= 8) {
            puntos += 1;
        }

        if (valor.length >= 12) {
            puntos += 1;
        }

        if (/[a-z]/.test(valor) && /[A-Z]/.test(valor)) {
            puntos += 1;
        }

        if (/\d/.test(valor)) {
            puntos += 1;
        }

        if (/[^A-Za-z0-9]/.test(valor)) {
            puntos += 1;
        }

        return puntos;
    }

    function nivelPassword(puntos) {
        if (puntos <= 1) {
            return 1;
        }

        if (puntos === 2) {
            return 2;
        }

        return puntos <= 4 ? 3 : 4;
    }

    function iniciarMedidorPassword() {
        var $campo = $('#password');
        var $barra = $('#password-strength-bar');
        var $texto = $('#password-strength-text');

        if (!$campo.length || !$barra.length || !$texto.length) {
            return;
        }

        $campo.on('input', function () {
            var valor = $campo.val();
            var estado = ESTADOS_PASSWORD[valor.length === 0 ? 0 : nivelPassword(puntuarPassword(valor))];

            $barra
                .removeClass('bg-danger bg-warning bg-info bg-success')
                .addClass(estado.clase)
                .css('width', estado.ancho + '%')
                .attr('aria-valuenow', estado.ancho);

            $texto.text(estado.texto);
        });
    }

    /* ------------------------------------------------------------------
     * 4. Vista previa de la foto de perfil elegida (antes de enviarla)
     * ------------------------------------------------------------------ */

    function iniciarVistaPreviaFoto() {
        var $input = $('#photo');

        if (!$input.length) {
            return;
        }

        var $caja = $('.auth-photo-preview');
        var $imagen = $caja.find('img');
        var $nombre = $caja.find('small');

        $input.on('change', function () {
            var archivo = this.files && this.files[0];

            // El custom-file de Bootstrap 4 muestra el nombre elegido.
            $input.next('.custom-file-label').text(archivo ? archivo.name : 'Profile picture (optional)');

            if (!archivo || archivo.type.indexOf('image/') !== 0) {
                $caja.addClass('d-none');
                return;
            }

            $nombre.text(archivo.name);
            $caja.removeClass('d-none');

            if (!window.FileReader) {
                return;
            }

            var lector = new FileReader();
            lector.onload = function (evento) {
                $imagen.attr('src', evento.target.result);
            };
            lector.readAsDataURL(archivo);
        });
    }

    /* ------------------------------------------------------------------
     * 5. Validación en el navegador
     * Cada formulario tiene su bloque; los mensajes quedan bajo el campo.
     * ------------------------------------------------------------------ */

    // Opciones comunes a todos los formularios de invitado.
    var opcionesComunes = {
        errorElement: 'span',
        errorClass: 'invalid-feedback',
        errorPlacement: function (error, element) {
            error.addClass('d-block');
            // El error del servidor se sustituye por el del navegador: nunca dos avisos.
            element.closest('.form-group').find('[data-server-error]').remove();
            error.insertAfter(element.closest('.input-group'));
        },
        highlight: function (element) {
            $(element).addClass('is-invalid');
        },
        unhighlight: function (element) {
            $(element).removeClass('is-invalid');
        }
    };

    function iniciarValidacion() {
        if (!$.fn.validate) {
            return;
        }

        // Login: el servidor no exige longitud mínima, así que aquí tampoco.
        var $login = $('#login-form');

        if ($login.length) {
            $login.validate($.extend({}, opcionesComunes, {
                rules: {
                    email: { required: true, email: true },
                    password: { required: true }
                },
                messages: {
                    email: {
                        required: 'Enter your email address.',
                        email: 'Enter a valid email address.'
                    },
                    password: {
                        required: 'Enter your password.'
                    }
                }
            }));
        }

        // Registro: mismas reglas que RegisterController (min:8 y confirmed).
        var $registro = $('#register-form');

        if ($registro.length) {
            $registro.validate($.extend({}, opcionesComunes, {
                rules: {
                    name: { required: true, maxlength: 255 },
                    email: { required: true, email: true, maxlength: 255 },
                    password: { required: true, minlength: 8 },
                    password_confirmation: { required: true, equalTo: '#password' }
                },
                messages: {
                    name: {
                        required: 'Enter your name.',
                        maxlength: 'Use 255 characters or fewer.'
                    },
                    email: {
                        required: 'Enter your email address.',
                        email: 'Enter a valid email address.',
                        maxlength: 'Use 255 characters or fewer.'
                    },
                    password: {
                        required: 'Choose a password.',
                        minlength: 'Use at least 8 characters.'
                    },
                    password_confirmation: {
                        required: 'Repeat the password.',
                        equalTo: 'The passwords do not match.'
                    }
                }
            }));
        }

        // Recuperación, paso 1: pedir el enlace por correo.
        var $recuperar = $('#forgot-form');

        if ($recuperar.length) {
            $recuperar.validate($.extend({}, opcionesComunes, {
                rules: {
                    email: { required: true, email: true }
                },
                messages: {
                    email: {
                        required: 'Enter your email address.',
                        email: 'Enter a valid email address.'
                    }
                }
            }));
        }

        // Recuperación, paso 2: elegir contraseña nueva (mismas reglas que el registro).
        var $reset = $('#reset-form');

        if ($reset.length) {
            $reset.validate($.extend({}, opcionesComunes, {
                rules: {
                    email: { required: true, email: true },
                    password: { required: true, minlength: 8 },
                    password_confirmation: { required: true, equalTo: '#password' }
                },
                messages: {
                    email: {
                        required: 'Enter your email address.',
                        email: 'Enter a valid email address.'
                    },
                    password: {
                        required: 'Choose a new password.',
                        minlength: 'Use at least 8 characters.'
                    },
                    password_confirmation: {
                        required: 'Repeat the new password.',
                        equalTo: 'The passwords do not match.'
                    }
                }
            }));
        }

        // Confirmar la contraseña actual (middleware password.confirm).
        var $confirmar = $('#confirm-form');

        if ($confirmar.length) {
            $confirmar.validate($.extend({}, opcionesComunes, {
                rules: {
                    password: { required: true }
                },
                messages: {
                    password: {
                        required: 'Enter your password.'
                    }
                }
            }));
        }
    }

    $(function () {
        iniciarToasts();
        iniciarBotonPassword();
        iniciarMedidorPassword();
        iniciarVistaPreviaFoto();
        iniciarValidacion();
    });
})(jQuery);
