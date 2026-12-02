# DEPLOY.md — Cómo subir CancionesArtistas a cPanel

Checklist para **este** proyecto, no una guía genérica de Laravel. Está escrito para
ejecutarse **de arriba abajo** y sin improvisar. Nada de lo que hay aquí cambia
configuración del repositorio: son pasos de servidor.

> **Antes de empezar:** copia de seguridad de la base de datos **y** de los archivos, y
> anota qué versión subes (`git log -1 --oneline`). Si algo sale mal, ese es el punto
> al que se vuelve.

---

## 1. Lo que tiene que tener el hosting

| Requisito | Valor de este proyecto |
|---|---|
| PHP | **8.3 o superior** (`composer.json`: `"php": "^8.3"`) |
| Laravel | **13.29.0** |
| Extensiones PHP | `openssl`, `pdo` + `pdo_mysql`, `mbstring`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`, **`gd`** (la usa la regla `image` de la foto de perfil) y `curl` |
| Base de datos | MySQL 8 o MariaDB 10.4+ |
| Composer | En el servidor, o se sube `vendor/` (en este repo está versionado) |
| Apache | `mod_rewrite` activo para `public/.htaccess` (ya existe en el repo) |

Comprobación rápida en cPanel → *Select PHP Version*: que la versión sea 8.3+ y que
`gd` y `fileinfo` estén marcadas.

---

## 2. Subir los archivos

> **Si el hosting es Hostinger compartido** (plan **Single**, Premium…), la **opción A no
> está disponible** en el dominio principal: la raíz es siempre `public_html`. En ese caso
> sigue **`DEPLOY-HOSTINGER.md`**, que desarrolla la opción B paso a paso (dos paquetes,
> las 3 líneas de `index.php` y el volcado SQL). Este archivo sirve para cPanel genérico o
> para un VPS, donde sí se puede elegir el *document root*.

**Opción A — recomendada: el dominio apunta a `public/`.**
El proyecto queda **fuera** de `public_html` y solo se expone lo público.

```
/home/USUARIO/cancionesartistas/        ← el proyecto completo
/home/USUARIO/cancionesartistas/public  ← document root del dominio
```

En cPanel → *Dominios* (o *Addon Domains*), pon **Document Root** en
`/home/USUARIO/cancionesartistas/public`.

**Opción B — todo dentro de `public_html`.** Solo si ese dominio no tiene otro sitio.
Hay que editar `public_html/index.php` para que los `require` apunten a
`__DIR__.'/../vendor/autoload.php'` y `__DIR__.'/../bootstrap/app.php'`, y mover el resto
del proyecto un nivel por encima. Es más frágil: **prefiere la opción A**.

**Qué NO subir:**

- `public/AdminLTE-v3.2.0-master/` → **118 MB**, es la fuente de la plantilla (con docs,
  build y Docker). Está en `.gitignore` a propósito. **No** hace falta para nada.
- `node_modules/`, `tests/`, `.git/` si quieres aligerar (opcional; `tests/` no estorba).

**Qué sí subir, y es grande:** `public/backend/` → **2054 archivos / 81,7 MB**. Es lo que
pinta el panel y las pantallas de invitado (CSS, JS, plugins, fuentes, imágenes de
AdminLTE). Si se sube a medias, la web "funciona" pero sin estilos.

---

## 3. `.env` de producción

Copia `.env.example` a `.env` en el servidor (o sube el tuyo y cámbialo). Valores que
importan:

```dotenv
APP_NAME=CancionesArtistas
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://tudominio.com

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=nombre_de_la_base
DB_USERNAME=usuario_de_la_base
DB_PASSWORD=la_clave

LOG_CHANNEL=daily
```

- **`APP_KEY`** se genera en el servidor con `php artisan key:generate` (nunca copies la
  clave del equipo de desarrollo).
- **`APP_URL` sin barra final.** De ahí salen **todos** los `asset()` de los dos layouts;
  si está mal, el CSS y el JS dan 404 y la página se ve "desnuda".
- **`APP_NAME` es la marca visible**: la leen el topbar, el sidebar, el footer, el
  `<title>` y la portada, porque `AppServiceProvider` hace
  `View::share('appName', config('app.name'))`. **Sin guion bajo**, como
  `CancionesArtistas`.
- **`APP_DEBUG=false`** en producción, sin excepciones: con `true`, cualquier error
  muestra rutas del servidor, consultas y variables de entorno.
- El **correo** de "olvidé mi contraseña" necesita `MAIL_MAILER`, `MAIL_HOST`,
  `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD` y `MAIL_FROM_ADDRESS` reales. Sin eso, el
  formulario existe pero no envía nada.

---

## 4. Dependencias

```bash
composer install --no-dev --optimize-autoloader
```

- En el servidor **nunca** `composer update`: cambia versiones y puede romper el proyecto.
- Si el hosting no da terminal, sube `vendor/` por FTP (ya está versionado en este repo) y
  sáltate este paso.

---

## 5. Permisos

| Carpeta | Permiso | Para qué |
|---|---|---|
| `storage/` (y subcarpetas) | escritura | sesiones, caché de vistas, `storage/logs/laravel.log` |
| `bootstrap/cache/` | escritura | caché de configuración y rutas |
| `public/uploads/users/` | escritura | **foto de perfil del registro** |
| `public/backend/`, `public/css/`, `public/js/` | solo lectura | assets estáticos |
| `.env` | solo lectura del dueño | **nunca** dentro de `public_html` |

```bash
chmod -R 775 storage bootstrap/cache public/uploads
```

En algunos hostings el grupo correcto no coincide y hay que usar `755`; si aparece un
error de permisos, prueba `775` primero y luego `755`.

---

## 6. Base de datos

```bash
php artisan migrate --force
```

- `--force` es obligatorio con `APP_ENV=production`, si no el comando pide confirmación
  interactiva y en cPanel se queda colgado.
- **Prohibido en el servidor:** `migrate:fresh`, `migrate:refresh`, `migrate:reset`,
  `db:wipe`. Borran datos reales.
- **No** ejecutes `db:seed` en producción: crea 10 usuarios, 20 canciones, 20 artistas y
  200 vínculos de prueba.
- Si el hosting da un panel de MySQL, crea antes la base, el usuario y **dale todos los
  privilegios sobre esa base** (sin eso: `SQLSTATE[HY000] [1045] Access denied`).

---

## 7. Cachés

Después de subir, y **cada vez** que cambies vistas, rutas o `.env`:

```bash
php artisan optimize:clear
php artisan optimize
```

`optimize` deja la configuración, las rutas y las vistas en caché (más rápido).
`optimize:clear` la borra (imprescindible cuando algo "no se actualiza").

---

## 8. Comprobaciones después de subir

| Qué abrir | Qué debe pasar |
|---|---|
| `https://tudominio.com/` | Portada con la ilustración, el eslogan y los botones **Sign up** / **Log in** |
| `/login` y `/register` | Las tarjetas con el panel azul a la izquierda (en móvil, sin panel) |
| `/password/reset` | Formulario "Forgot your password?" |
| Login con un usuario real | Entra a `/home` con los 3 contadores (canciones, artistas, vínculos) |
| `/songs` y `/artists` | Tablas con DataTables (buscador y paginación) y formularios con Select2 |
| `/enrollments` | Una tarjeta por artista con sus canciones y el botón **Remove** |
| Registro **con foto** | La foto aparece en la barra superior; el archivo está en `public/uploads/users/` |
| DevTools → Network | Sin 404 en `backend/…`, `css/auth.css` ni `js/auth.js` |
| DevTools → Console | Sin errores de JavaScript (Toastr, validación y el botón del ojo cargan) |

Prueba rápida de que el servidor ve bien los assets, desde el navegador:
`https://tudominio.com/backend/dist/css/adminlte.min.css` y
`https://tudominio.com/css/auth.css` deben mostrar el CSS, no un 404.

---

## 9. Lo que **no** hace falta

- **`npm install` / `npm run build`**: el frontend **no pasa por Vite**. Los estilos y
  scripts son archivos estáticos en `public/backend/` más `public/css/` y `public/js/`.
  (`@vite` se quitó de los dos layouts el 2026-10-22 porque sin
  `public/build/manifest.json` daba **500 en todas las páginas**.)
- **`php artisan storage:link`**: las fotos de perfil se guardan directamente en
  `public/uploads/users/`, no en `storage/app/public`.
- Colas, workers, API o websockets: el proyecto no los usa.
- `node_modules/` en el servidor.

---

## 10. Problemas típicos

| Síntoma | Causa probable | Qué hacer |
|---|---|---|
| **500 en todas las páginas** | Falta `APP_KEY`, o `storage/` sin permisos | `php artisan key:generate`, `chmod -R 775 storage bootstrap/cache`, `optimize:clear`, y mirar `storage/logs/laravel.log` |
| La página carga **sin estilos** | `APP_URL` incorrecto o el document root no apunta a `public/` | Corregir `APP_URL` (sin barra final) y `optimize:clear` |
| **404** en `backend/plugins/...` | Subida incompleta o mayúsculas distintas | Comprobar la URL directa; resubir `public/backend/` |
| `SQLSTATE[HY000] [1045] Access denied` | Usuario o clave de la base, o sin privilegios | Revisar `DB_*` y los privilegios del usuario en cPanel |
| `The only supported ciphers are AES-128-CBC…` | `APP_KEY` de otro proyecto o vacía | `php artisan key:generate` |
| Al registrarse con foto: *"must be an image"* | Falta la extensión `gd` o `fileinfo` | Activarlas en *Select PHP Version* |
| El login entra pero pierde la sesión | `storage/framework/sessions` sin escritura | Permisos en `storage/` |
| El correo de recuperación no llega | `MAIL_*` sin configurar | Configurar SMTP real y probar |
| Los cambios no se ven | Caché de vistas/config | `php artisan optimize:clear` |

---

## 11. Volver atrás

1. Restaura la copia de la base de datos.
2. Restaura la carpeta del proyecto (o `git checkout` de la versión anterior, si subiste con git).
3. `php artisan optimize:clear`.

Si el despliegue incluyó migraciones nuevas, ten en cuenta que la copia de la base debe
ser **anterior** a esas migraciones.

---

## 12. Seguridad mínima

- `.env` **fuera** de `public_html`: por URL nunca debe ser accesible.
- `APP_DEBUG=false` siempre.
- HTTPS con el certificado de cPanel; si el hosting lo permite, fuerza la redirección
  desde `.htaccess`.
- No dejes `public/AdminLTE-v3.2.0-master/` en el servidor.
- La carpeta `public/uploads/` es pública por diseño (son las fotos de perfil): no subas
  ahí nada que no deba verse.
