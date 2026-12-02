<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;

uses(RefreshDatabase::class);

test('el login muestra "Remember me", el enlace a registro y el botón a ancho completo', function () {
    $html = $this->get(route('login'))->assertOk()->getContent();

    // El trait AuthenticatesUsers lee $request->boolean('remember'): basta con el checkbox.
    expect($html)->toContain('name="remember"');
    expect($html)->toContain('id="remember"');
    expect($html)->toContain(route('register'));

    // El botón de envío ya no va dentro de un col-6: ocupa toda la tarjeta.
    expect($html)->toContain('btn btn-primary btn-block');
});

test('el registro tiene las etiquetas div balanceadas', function () {
    $html = $this->get(route('register'))->assertOk()->getContent();

    // El HTML roto tenía 19 </div> para 18 <div>.
    expect(substr_count($html, '<div'))->toBe(substr_count($html, '</div>'));
});

test('el registro cierra el formulario dentro del card-body', function () {
    $html = $this->get(route('register'))->getContent();

    // Se mira solo lo que hay entre </form> y </main> (el resto es el layout):
    // deben quedar los cierres de card-body, card y register-box.
    $despuesDelFormulario = substr($html, strpos($html, '</form>'));
    $dentroDelPanel = substr($despuesDelFormulario, 0, strpos($despuesDelFormulario, '</main>'));

    expect(substr_count($dentroDelPanel, '</div>'))->toBe(3);
});

test('el nombre de la app se comparte a todas las vistas con View::share', function () {
    $appName = config('app.name');

    // Pantallas de invitado (login-box, sin panel).
    expect($this->get(route('login'))->getContent())->toContain(e($appName));

    // Panel: topbar, sidebar y footer leen el mismo $appName.
    $this->actingAs(User::factory()->create());
    expect($this->get(route('home'))->getContent())->toContain(e($appName));
});

test('los <script> de los layouts quedan dentro de <body>', function () {
    // Layout de autenticación.
    $html = $this->get(route('login'))->getContent();
    expect(strpos($html, 'adminlte.min.js'))->toBeLessThan(strpos($html, '</body>'));
    expect(strpos($html, 'jquery.min.js'))->toBeLessThan(strpos($html, '</body>'));

    // Layout del panel.
    $this->actingAs(User::factory()->create());
    $html = $this->get(route('home'))->getContent();
    expect(strpos($html, 'selectors.js'))->toBeLessThan(strpos($html, '</body>'));
    expect(strpos($html, '</body>'))->toBeLessThan(strpos($html, '</html>'));
});

test('ningún <div> es hijo directo de un <ul> en el topbar', function () {
    $this->actingAs(User::factory()->create());
    $html = $this->get(route('home'))->getContent();

    // loadHTML ignora diferencias de HTML5; aquí basta para revisar la jerarquía.
    libxml_use_internal_errors(true);
    $doc = new DOMDocument;
    $doc->loadHTML($html);
    libxml_clear_errors();

    foreach ($doc->getElementsByTagName('ul') as $ul) {
        foreach ($ul->childNodes as $hijo) {
            expect($hijo->nodeName)->not->toBe('div');
        }
    }
});

test('el layout de invitado carga los assets propios y la ilustración', function () {
    $html = $this->get(route('login'))->assertOk()->getContent();

    expect($html)->toContain(asset('css/auth.css'));
    expect($html)->toContain(asset('js/auth.js'));
    expect($html)->toContain(asset('backend/plugins/toastr/toastr.min.js'));
    expect($html)->toContain('class="auth-visual"');

    // La ilustración es decorativa: no debe anunciarse a los lectores de pantalla.
    expect($html)->toContain('aria-hidden="true"');
});

test('los assets propios existen de verdad bajo public/', function () {
    // Un asset() mal escrito no da error en pantalla: solo 404 silencioso.
    expect(public_path('css/auth.css'))->toBeFile();
    expect(public_path('js/auth.js'))->toBeFile();
});

test('public/img existe para las imágenes propias', function () {
    // El material de la UT V usa asset() con public/css|js|img; la carpeta no existía.
    // El .gitkeep la mantiene en el repositorio aunque esté vacía.
    expect(public_path('img'))->toBeDirectory();
    expect(public_path('img/.gitkeep'))->toBeFile();
});

test('los flash y los errores de validación viajan a Toastr como JSON', function () {
    $html = $this->withSession(['status' => 'We have emailed your password reset link.'])
        ->get(route('login'))
        ->getContent();

    expect($html)->toContain('id="flash-data"');
    expect($html)->toContain('We have emailed your password reset link.');
    expect($html)->toContain('application/json');
});

test('sin mensajes no se imprime el contenedor de toasts', function () {
    $html = $this->get(route('login'))->getContent();

    expect($html)->not->toContain('id="flash-data"');
});

test('la portada usa el layout de invitado y ofrece registro y login', function () {
    $html = $this->get(route('welcome'))->assertOk()->getContent();

    expect($html)->toContain('class="auth-split"');
    expect($html)->toContain('Sign up');
    expect($html)->toContain('Log in');
    expect($html)->toContain(route('register'));
    expect($html)->toContain(route('login'));
});

test('la portada ya no carga Tailwind por CDN ni deja enlaces muertos', function () {
    $html = $this->get(route('welcome'))->getContent();

    expect($html)->not->toContain('cdn.tailwindcss.com');
    expect($html)->not->toContain('href="#"');
});

test('la ilustración repetida no duplica ids de SVG', function () {
    $html = $this->get(route('welcome'))->getContent();

    // Panel lateral (escritorio) y copia de la tarjeta (móvil): cada una con su sufijo.
    expect(substr_count($html, 'id="vinylGrad-panel"'))->toBe(1);
    expect(substr_count($html, 'id="vinylGrad-welcome"'))->toBe(1);
});

test('el formulario de login lleva CSRF, id, novalidate y el botón de ver la contraseña', function () {
    $html = $this->get(route('login'))->assertOk()->getContent();

    expect($html)->toContain('name="_token"');          // @csrf
    expect($html)->toContain('id="login-form"');
    expect($html)->toContain('novalidate');
    expect($html)->toContain('data-password-for="#password"');
    expect($html)->toContain('btn-toggle-password');

    // El layout carga jquery-validation antes de nuestro JS.
    expect($html)->toContain(asset('backend/plugins/jquery-validation/jquery.validate.min.js'));
    expect(strpos($html, 'jquery.validate.min.js'))->toBeLessThan(strpos($html, asset('js/auth.js')));
});

test('tras un login fallido se recupera el email y se marca el campo con el error del servidor', function () {
    // from(): el trait redirige con back(); así vuelve al login y no a la portada.
    $html = $this->from(route('login'))
        ->followingRedirects()
        ->post(route('login'), [
            'email' => 'nadie@example.com',
            'password' => 'clave-mala',
        ])
        ->assertOk()
        ->getContent();

    // old('email') conserva lo escrito y $errors pinta el aviso bajo el campo.
    expect($html)->toContain('value="nadie@example.com"');
    expect($html)->toContain('data-server-error');
    expect($html)->toContain('These credentials do not match our records.');
    expect($html)->toContain('is-invalid');
});

test('el registro es multipart, con foto opcional y medidor de contraseña', function () {
    $html = $this->get(route('register'))->assertOk()->getContent();

    // Sin enctype la foto no viaja en el POST.
    expect($html)->toContain('enctype="multipart/form-data"');
    expect($html)->toContain('id="register-form"');
    expect($html)->toContain('novalidate');
    expect($html)->toContain('name="photo"');
    expect($html)->toContain('name="password_confirmation"');
    expect($html)->toContain('id="password-strength-bar"');
    expect($html)->toContain('data-password-for="#password-confirm"');
});

test('el registro guarda la foto opcional en public/uploads/users', function () {
    $this->post(route('register'), [
        'name' => 'Ana Torres',
        'email' => 'ana@example.com',
        'password' => 'secreto-123',
        'password_confirmation' => 'secreto-123',
        'photo' => UploadedFile::fake()->image('ana.jpg', 200, 200),
    ])->assertRedirect('/home');

    $user = User::where('email', 'ana@example.com')->firstOrFail();
    $ruta = public_path('uploads/users/'.$user->photo);

    expect($user->photo)->not->toBeNull();
    expect($ruta)->toBeFile();

    // La prueba borra su propio archivo para no ensuciar el repositorio.
    unlink($ruta);
});

test('el registro sin foto deja users.photo en null', function () {
    $this->post(route('register'), [
        'name' => 'Luis Prado',
        'email' => 'luis@example.com',
        'password' => 'secreto-123',
        'password_confirmation' => 'secreto-123',
    ])->assertRedirect('/home');

    expect(User::where('email', 'luis@example.com')->value('photo'))->toBeNull();
});

test('el registro rechaza contraseñas cortas y conserva lo que se escribió', function () {
    $html = $this->from(route('register'))
        ->followingRedirects()
        ->post(route('register'), [
            'name' => 'Ana Torres',
            'email' => 'ana@example.com',
            'password' => 'corta',
            'password_confirmation' => 'otra',
        ])
        ->assertOk()
        ->getContent();

    expect($html)->toContain('value="Ana Torres"');
    expect($html)->toContain('data-server-error');
    expect(User::where('email', 'ana@example.com')->exists())->toBeFalse();
});

test('la pantalla de "olvidé mi contraseña" usa el layout de invitado y apunta a password.email', function () {
    $html = $this->get(route('password.request'))->assertOk()->getContent();

    expect($html)->toContain('id="forgot-form"');
    expect($html)->toContain('action="'.route('password.email').'"');
    expect($html)->toContain('class="auth-split"');

    // Restos de Bootstrap 3 y del helper de traducción que ya no se usa.
    expect($html)->not->toContain('glyphicon');
    expect($html)->not->toContain('col-xs-12');
});

test('la pantalla de nueva contraseña lleva el token, el email y el medidor', function () {
    $html = $this->get(route('password.reset', ['token' => 'token-de-prueba', 'email' => 'ana@example.com']))
        ->assertOk()
        ->getContent();

    expect($html)->toContain('id="reset-form"');
    expect($html)->toContain('name="token" value="token-de-prueba"');
    expect($html)->toContain('value="ana@example.com"');
    expect($html)->toContain('id="password-strength-bar"');
    expect($html)->toContain('action="'.route('password.update').'"');
});

test('la pantalla de confirmar contraseña ya no usa el layout del panel', function () {
    $html = $this->actingAs(User::factory()->create())
        ->get(route('password.confirm'))
        ->assertOk()
        ->getContent();

    expect($html)->toContain('id="confirm-form"');
    expect($html)->toContain('class="auth-split"');

    // layouts.app monta el wrapper de AdminLTE; el layout de invitado no.
    expect($html)->not->toContain('class="wrapper"');
});

test('la vista de verificar correo no revienta si falta la ruta de reenvío', function () {
    $this->view('auth.verify')
        ->assertSee('Verify your email')
        ->assertDontSee('verification/resend');
});

test('todas las rutas locales de assets que sirven los layouts existen en public/', function () {
    // Se revisan las dos caras del proyecto: invitado y panel.
    $paginas = [
        'login' => $this->get(route('login'))->getContent(),
    ];

    $this->actingAs(User::factory()->create());
    $paginas['home'] = $this->get(route('home'))->getContent();

    $base = url('/');

    foreach ($paginas as $nombre => $html) {
        preg_match_all('/(?:href|src)="([^"]+)"/', $html, $coincidencias);

        foreach (array_unique($coincidencias[1]) as $url) {
            // Solo rutas locales; Google Fonts y demás externos quedan fuera.
            if (! str_starts_with($url, $base)) {
                continue;
            }

            $ruta = ltrim((string) parse_url($url, PHP_URL_PATH), '/');

            // Las rutas con nombre (login, home, songs…) no son archivos.
            if (! preg_match('/\.(css|js|png|jpe?g|gif|svg|ico|webp|avif|woff2?|ttf|eot|map)$/i', $ruta)) {
                continue;
            }

            // Un asset() mal escrito no da error en pantalla: solo un 404 silencioso.
            expect(public_path($ruta))->toBeFile("La página {$nombre} pide {$ruta} y no existe.");
        }
    }
});

test('los layouts no cargan librerías desde CDNs externos (solo la fuente de Google)', function () {
    $paginas = [
        'login' => $this->get(route('login'))->getContent(),
    ];

    $this->actingAs(User::factory()->create());
    $paginas['home'] = $this->get(route('home'))->getContent();

    $base = url('/');

    foreach ($paginas as $nombre => $html) {
        preg_match_all('/(?:href|src)="(https?:\/\/[^"]+)"/', $html, $coincidencias);

        $externas = array_filter(
            array_unique($coincidencias[1]),
            fn (string $url) => ! str_starts_with($url, $base)
        );

        foreach ($externas as $url) {
            // La única excepción declarada es Google Fonts (venía con la plantilla).
            expect($url)->toStartWith('https://fonts.googleapis.com', "La página {$nombre} carga un externo no previsto.");
        }
    }
});
