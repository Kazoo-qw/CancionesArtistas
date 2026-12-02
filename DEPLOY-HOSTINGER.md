# DEPLOY-HOSTINGER.md — Subir CancionesArtistas a Hostinger

Guía concreta para este proyecto en **Hostinger (hosting compartido, hPanel)**.
Complementa a `DEPLOY.md` (que es genérico); si hay diferencias, **manda este archivo**.

**Plan objetivo: Single** (1 sitio, 1 base de datos, **sin SSH, sin Git y sin Composer**).
Todo lo que en otros planes se hace con `composer` o `php artisan` está resuelto en la
sección 11; no hace falta ejecutar nada en el servidor.

---

## 0. Resumen en 30 segundos

1. En Hostinger **no puedes cambiar la carpeta raíz del dominio principal**: siempre es
   `public_html`. Por eso el proyecto va **al lado** de `public_html`, no dentro.
2. Se suben **dos paquetes**: el proyecto (con `vendor/`, 67,7 MB) y el contenido de
   `public/` (82 MB, sin la fuente de AdminLTE) → a `public_html`.
3. Se editan **3 líneas** de `public_html/index.php` para que apunten al proyecto.
4. Se crea `.env` **en el servidor** (no se sube el de tu PC).
5. Se crea la base de datos en hPanel y se importa un `.sql` **o** se corre
   `migrate --force` si tienes SSH. En el plan **Single** (sin SSH) es **siempre** el `.sql`.
6. Permisos de escritura en `storage/`, `bootstrap/cache/` y `public_html/uploads/`.
7. SSL gratis de hPanel + *Force HTTPS*, y `APP_URL` con `https://`.
8. En Single **no hay `php artisan`**: la `APP_KEY` se genera en tu PC y las cachés se
   limpian borrando archivos (sección 11).

---

## 1. Cómo queda la estructura en Hostinger

Hostinger (hPanel actual) guarda cada web en:

```
/home/uXXXXXXXX/domains/tudominio.com/
├── public_html/                 ← ESTA es la raíz web (no se puede cambiar)
└── cancionesartistas/           ← aquí va el proyecto
```

En planes/cuentas antiguas la ruta es `/home/uXXXXXXXX/public_html`. Da igual el nombre:
lo importante es que **`cancionesartistas/` sea hermana de `public_html`**.

```
/home/uXXXXXXXX/domains/tudominio.com/
├── public_html/                 ← SOLO el contenido de public/
│   ├── index.php                ← el de Laravel, con 3 líneas cambiadas
│   ├── .htaccess                ← el de Laravel, tal cual
│   ├── favicon.ico
│   ├── robots.txt
│   ├── backend/                 ← AdminLTE (81,7 MB)
│   ├── css/                     ← auth.css
│   ├── js/                      ← auth.js
│   └── uploads/users/           ← fotos de perfil (escritura)
└── cancionesartistas/
    ├── .env                     ← se crea aquí, en el servidor
    ├── app/
    ├── artisan
    ├── bootstrap/
    ├── composer.json
    ├── composer.lock
    ├── config/
    ├── database/
    ├── lang/
    ├── public/                  ← queda aquí dentro, sin usar
    ├── resources/
    ├── routes/
    ├── storage/
    ├── tests/                   ← opcional (no se usa en producción)
    └── vendor/                  ← 67,7 MB / 10.320 archivos
```

> **¿Y si uso un subdominio o un dominio adicional?** Entonces sí puedes elegir carpeta:
> apunta su raíz a `.../cancionesartistas/public` y te ahorras el paso 5. Es la opción más
> limpia, pero **no** sirve para el dominio principal.

---

## 2. Qué se sube, qué no y adónde va

| Origen en tu PC | Destino en Hostinger | Tamaño |
|---|---|---|
| `app/`, `bootstrap/`, `config/`, `database/`, `lang/`, `resources/`, `routes/`, `storage/`, `vendor/`, `artisan`, `composer.json`, `composer.lock` | `cancionesartistas/` | ~68 MB |
| `public/backend/` | `public_html/backend/` | **81,7 MB / 2056 archivos** |
| `public/css/`, `public/js/` | `public_html/css/`, `public_html/js/` | 10 KB |
| `public/uploads/` | `public_html/uploads/` | ~0,3 MB |
| `public/index.php`, `public/.htaccess`, `public/favicon.ico`, `public/robots.txt` | `public_html/` | 8 KB |
| `.env` | `cancionesartistas/.env` | **se crea en el servidor** |

**NO subir nunca:**

- `public/AdminLTE-v3.2.0-master/` → **118 MB** de fuente de la plantilla (con docs, build
  y Docker). Está en `.gitignore` y no hace falta para nada.
- `.env` de tu PC → tiene la base local y la clave de desarrollo. Se crea uno nuevo.
- `node_modules/` → no existe en este proyecto; el frontend no pasa por npm.
- `.git/` → no hace falta en el servidor (sube el zip, no el repo).
- `storage/logs/*.log` → pueden tener rutas y datos de tu equipo.
- `storage/framework/views/*.php` → 32 vistas compiladas; se regeneran solas.
- `bootstrap/cache/*.php` → `packages.php` y `services.php` con rutas de tu PC.
- `tests/` → opcional. Si lo subes, no estorba; si no, ahorras 7 archivos.

---

## 3. Preparar los paquetes en tu PC

Desde `C:\laragon\www\CancionesArtistas`, con PHP en el PATH:

```powershell
$env:Path += ";C:\laragon\bin\php\php-8.3.33-Win32-vs16-x64"

# 1) Que no viaje ninguna caché con rutas de tu PC
php artisan optimize:clear
Remove-Item storage\logs\*.log -Force -ErrorAction SilentlyContinue
Remove-Item storage\framework\views\*.php -Force -ErrorAction SilentlyContinue
Remove-Item storage\framework\sessions\* -Force -ErrorAction SilentlyContinue
Remove-Item bootstrap\cache\*.php -Force -ErrorAction SilentlyContinue
```

```powershell
# 2) Paquete del proyecto (sin la carpeta public, que va aparte).
#    Los --exclude dejan fuera logs y cachés sin borrar nada en tu equipo.
tar.exe -a -c -f "$env:TEMP\ca-proyecto.zip" `
  --exclude='storage/logs/*.log' `
  --exclude='storage/framework/views/*.php' `
  --exclude='storage/framework/sessions/*' `
  --exclude='storage/framework/cache/data/*' `
  --exclude='bootstrap/cache/*.php' `
  app bootstrap config database lang resources routes storage vendor artisan composer.json composer.lock .env.example
```

```powershell
# 3) Paquete de lo público, sin la fuente de AdminLTE
$tmp = "$env:TEMP\ca-public"
Remove-Item $tmp -Recurse -Force -ErrorAction SilentlyContinue
Copy-Item public $tmp -Recurse
Remove-Item "$tmp\AdminLTE-v3.2.0-master" -Recurse -Force

# -Force para que entren los archivos ocultos (.htaccess)
$items = Get-ChildItem -Force $tmp | Select-Object -ExpandProperty Name
tar.exe -a -c -f "$env:TEMP\ca-public.zip" -C $tmp $items
```

**Por qué `tar.exe` y no `Compress-Archive`** (probado aquí; las dos trampas son reales):

- `Compress-Archive` de PowerShell 5.1 guarda las rutas con **barra invertida**
  (`app\Http\…`). Al extraer en Linux/Hostinger los archivos salen con nombres raros o no
  se encuentran.
- Además, `Compress-Archive -Path "$tmp\*"` **se salta los archivos ocultos**, y
  `.htaccess` es oculto: sin él tendrías 404 en `/login`, `/songs`, etc.
- En la prueba real, `Compress-Archive` además **no pudo añadir `artisan`** (archivo
  bloqueado) y el paquete quedó incompleto.
- `tar.exe` viene con Windows 10/11 (`C:\Windows\System32\tar.exe`) y escribe las rutas con
  `/`, como espera cualquier extractor de Linux.

Tamaños **medidos** al preparar esta guía: **`ca-proyecto.zip` = 36,3 MB** (12.210
entradas) y **`ca-public.zip` = 21,6 MB** (2.359 entradas).

Comprobación rápida del paquete público (opcional):

```powershell
Add-Type -AssemblyName System.IO.Compression.FileSystem
$zip = [System.IO.Compression.ZipFile]::OpenRead("$env:TEMP\ca-public.zip")
$zip.Entries.Count                                                      # ~2.359
$zip.Entries | Where-Object { $_.FullName -in '.htaccess','index.php' } # deben salir los dos
$zip.Dispose()
```

---

## 4. Subir a Hostinger (sin SSH)

1. hPanel → **Archivos → Administrador de archivos**.
2. Entra en `domains/tudominio.com/` (o en `/public_html` si tu cuenta es antigua).
3. Crea la carpeta `cancionesartistas` **al mismo nivel que `public_html`**.
4. Sube `ca-proyecto.zip`, entra en `cancionesartistas/` y usa **Extraer**.
   → Debe quedar `cancionesartistas/app/…`, **no** `cancionesartistas/ca-proyecto/app/…`.
5. Entra en `public_html/`, sube `ca-public.zip` y **Extraer**.
6. **Borra lo que Hostinger pone por defecto** en `public_html`: `default.php`,
   `index.html`, `coming-soon.html` o similar. Si no, puedes ver su página de bienvenida
   en vez del login. **No borres `.well-known/`** (ahí vive el certificado SSL).

Si el Administrador de archivos no acepta un zip de este tamaño, sube por **FTP/SFTP**
(FileZilla; los datos están en hPanel → *Archivos → Cuentas FTP*). Nunca por el gestor de
"instalador de aplicaciones": no sirve para un Laravel ya hecho.

> Alternativa: hPanel → *Avanzado → GIT* puede desplegar desde GitHub. Traería también
> `vendor/` y **`.env` versionado** (este repo lo tiene en Git), así que habría que
> reemplazar el `.env` en el acto. El zip es más predecible.

---

## 5. Editar `public_html/index.php` (paso obligatorio)

El `index.php` que llega de `public/` busca el proyecto **un nivel arriba**. En Hostinger
el proyecto está en **otra carpeta**, así que hay que decirle dónde. Abre
`public_html/index.php` en el editor de hPanel y déjalo **exactamente** así:

```php
<?php

use Illuminate\Foundation\Application;
use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

// Determine if the application is in maintenance mode...
if (file_exists($maintenance = __DIR__.'/../cancionesartistas/storage/framework/maintenance.php')) {
    require $maintenance;
}

// Register the Composer autoloader...
require __DIR__.'/../cancionesartistas/vendor/autoload.php';

// Bootstrap Laravel and handle the request...
/** @var Application $app */
$app = require_once __DIR__.'/../cancionesartistas/bootstrap/app.php';

$app->handleRequest(Request::capture());
```

Son **tres líneas** (`maintenance.php`, `vendor/autoload.php` y `bootstrap/app.php`): las
tres llevan ahora `../cancionesartistas/`. Si te equivocas en una, verás un 500 o una
página en blanco.

> Si usaste la opción del subdominio con raíz en `.../public`, **no edites nada**: ese
> `index.php` ya funciona tal cual.

---

## 6. Crear el `.env` en el servidor

Archivo: `.../cancionesartistas/.env` (crea uno nuevo con el editor de hPanel, no subas el
tuyo). Contenido base — cambia los valores marcados:

```dotenv
APP_NAME=CancionesArtistas
APP_ENV=production
APP_KEY=
APP_DEBUG=false
APP_URL=https://tudominio.com

APP_LOCALE=en
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=en_US

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=uXXXXXXXX_canciones
DB_USERNAME=uXXXXXXXX_usuario
DB_PASSWORD=la_clave_que_eliges

SESSION_DRIVER=database
SESSION_LIFETIME=120
QUEUE_CONNECTION=database
CACHE_STORE=database

MAIL_MAILER=smtp
MAIL_HOST=smtp.hostinger.com
MAIL_PORT=465
MAIL_ENCRYPTION=ssl
MAIL_USERNAME=no-reply@tudominio.com
MAIL_PASSWORD=la_clave_del_buzon
MAIL_FROM_ADDRESS="no-reply@tudominio.com"
MAIL_FROM_NAME="${APP_NAME}"
```

Puntos que se rompen si están mal:

- **`APP_URL` sin barra final y con `https://`**: de ahí salen **todos** los `asset()` de
  los dos layouts. Si está mal, no carga el CSS y la web se ve "desnuda" (404 silencioso).
- **`APP_KEY`**: genérala en tu PC sin tocar archivos y pégala:
  ```powershell
  php artisan key:generate --show
  ```
  Ese comando **imprime** una clave `base64:…` y no modifica nada. Si la dejas vacía,
  verás `No application encryption key has been specified`.
- **`APP_DEBUG=false`**: en producción, siempre. Con `true`, cualquier error enseña rutas
  del servidor y variables de entorno.
- **`DB_HOST=localhost`** en hosting compartido. Si pones una IP, verás
  `SQLSTATE[HY000] [2002]`.
- **Los nombres de base de datos y usuario llevan el prefijo `uXXXXXXXX_`** que asigna
  Hostinger. Cópialos tal cual desde hPanel, no los inventes.
- **`APP_NAME` es la marca visible** (topbar, sidebar, footer, `<title>` y portada): la lee
  `View::share('appName', config('app.name'))`. Sin guion bajo: `CancionesArtistas`.
- El **correo de "olvidé mi contraseña"** necesita un buzón real de Hostinger. Si no lo
  configuras, el formulario funciona pero el correo no sale.

---

## 7. Base de datos

### Opción A — sin SSH (la más segura): importar un `.sql`

1. hPanel → **Bases de datos → MySQL**: crea la base y un usuario, y **dale todos los
   privilegios sobre esa base**. Anota los tres datos (base, usuario, contraseña): van al
   `.env`.
2. En tu PC, exporta la base local:
   ```powershell
   C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysqldump.exe -u root CancionesArtistas > "$env:TEMP\ca-db.sql"
   ```
   (o phpMyAdmin → *Exportar* → SQL).
3. hPanel → **phpMyAdmin** de esa base → *Importar* → sube `ca-db.sql`.

Ventajas: te llevas los usuarios y datos que ya tienes y **no hace falta correr
migraciones**. Las tablas `sessions`, `cache` y `jobs` también vienen en el volcado, así que
`SESSION_DRIVER=database` funciona desde el primer minuto.

> La collation de este proyecto es **`utf8mb4_unicode_ci`** (verificado en
> `config/database.php`), así que el volcado entra sin problemas en MariaDB/MySQL de
> Hostinger. Si hubiera sido `utf8mb4_0900_ai_ci` (solo MySQL 8) habría fallado.

### Opción B — con SSH y base vacía

```bash
cd ~/domains/tudominio.com/cancionesartistas
php artisan migrate --force
```

`--force` es obligatorio con `APP_ENV=production`. **Prohibido** en el servidor:
`migrate:fresh`, `migrate:refresh`, `migrate:reset`, `db:wipe` y `db:seed` (el seeder crea
20 canciones y 10 usuarios de prueba). Con base vacía tendrás que **registrarte** en
`/register` para tener tu primer usuario.

---

## 8. Permisos

En el Administrador de archivos: selecciona la carpeta → *Permisos*.

| Carpeta | Permiso |
|---|---|
| `cancionesartistas/storage/` (y subcarpetas) | **755** (si falla, 775) |
| `cancionesartistas/bootstrap/cache/` | **755** (si falla, 775) |
| `public_html/uploads/` y `public_html/uploads/users/` | **755** (si falla, 775) |
| el resto | 755 carpetas / 644 archivos |

En Hostinger PHP corre con tu propio usuario (LiteSpeed), así que **755 suele bastar**;
solo si ves `The stream or file "…/laravel.log" could not be opened` hay que subir a 775.

Con SSH:

```bash
cd ~/domains/tudominio.com/cancionesartistas
find storage bootstrap/cache -type d -exec chmod 755 {} \;
find storage bootstrap/cache -type f -exec chmod 644 {} \;
chmod -R 755 ~/domains/tudominio.com/public_html/uploads
```

---

## 9. SSL y HTTPS

1. hPanel → **Seguridad → SSL** → instala el certificado gratuito del dominio (y del
   `www` si lo usas).
2. Activa **Force HTTPS**.
3. Comprueba que `APP_URL` empieza por `https://`. Si no, el navegador bloquea CSS y JS
   por contenido mixto.

---

## 10. Comprobaciones después de subir

| Qué abrir | Qué debe pasar |
|---|---|
| `https://tudominio.com/` | Portada con la ilustración, el eslogan y **Sign up** / **Log in** |
| `https://tudominio.com/login` | Tarjeta con el panel azul a la izquierda (en móvil, sin panel) |
| `https://tudominio.com/register` | Formulario con foto opcional y medidor de contraseña |
| `https://tudominio.com/password/reset` | "Forgot your password?" |
| Login con un usuario real | Entra a `/home` con los 3 contadores |
| `/songs`, `/artists` | Tablas con DataTables y formularios con Select2 |
| `/enrollments` | Tarjetas por artista con **Remove** |
| Registro **con foto** | La foto sale en la barra superior y queda en `public_html/uploads/users/` |
| `https://tudominio.com/css/auth.css` | Muestra el CSS (si da 404, el `public_html` está mal) |
| `https://tudominio.com/backend/dist/css/adminlte.min.css` | Muestra el CSS de AdminLTE |
| DevTools → Console | Sin errores de JS |
| DevTools → Network | Sin 404 en `backend/`, `css/`, `js/` |

Prueba de fuego del `index.php`: si `/` devuelve **500**, casi siempre es el `index.php`
del paso 5 o el `.env`; si devuelve **403**, falta el `.htaccess` o el `index.php`.

---

## 11. Plan Single (sin SSH): qué no aplica

El plan **Single** es el más básico de Hostinger: **1 sitio web, 1 base de datos, sin SSH,
sin Git y sin Composer**. No hay nada que ejecutar en el servidor: todo se hace desde el
**Administrador de archivos**, **phpMyAdmin** y el **`.env`**.

| Lo que en otros planes se hace con SSH | Cómo se hace en Single |
|---|---|
| `composer install` | `vendor/` **viaja dentro** de `ca-proyecto.zip` (67,7 MB) |
| `php artisan key:generate` | Se genera en tu PC con `php artisan key:generate --show` y se pega en el `.env` |
| `php artisan migrate --force` | Se **importa** `ca-db.sql` desde phpMyAdmin (sección 7, opción A) |
| `php artisan optimize` / `optimize:clear` | **No existen**: si un cambio "no se ve", borra `bootstrap/cache/*.php` y `storage/framework/views/*.php` desde el Administrador de archivos |
| `git clone` / despliegue Git | Se sube el zip (o por FTP con FileZilla) |
| `rsync` / `scp` | FTP: hPanel → *Archivos → Cuentas FTP* |

**Rutas del plan Single.** Al tener un solo sitio, hPanel no crea la carpeta `domains/`:

```
/home/uXXXXXXXX/public_html/          ← lo público (contenido de public/)
/home/uXXXXXXXX/cancionesartistas/    ← el proyecto (app, config, vendor, .env…)
```

**Limpiar cachés sin artisan** (es el único "mantenimiento" que necesitas):

1. Administrador de archivos → `cancionesartistas/bootstrap/cache/` → borra **los `.php`**
   (`packages.php`, `services.php`, y `config.php` o `routes-*.php` si aparecen).
   **No borres `.gitignore`.**
2. `cancionesartistas/storage/framework/views/` → borra los `.php` compilados.
3. Recarga la web: Laravel los regenera solo.

**Otros detalles del plan:**

- **1 base de datos**: más que suficiente; la app solo usa una.
- **Sin respaldos automáticos frecuentes**: baja una copia de tu `.sql` de producción de
  vez en cuando (phpMyAdmin → *Exportar*).
- **Sin SSH no hay `composer`**: si algún día hace falta una librería PHP nueva, hay que
  añadirla en local (`composer require`), volver a empaquetar `vendor/` y resubirlo.

### Si algún día pasas a Business / Cloud

```bash
cd ~/domains/tudominio.com/cancionesartistas

php -v                       # debe ser 8.3+; si no, cámbialo en hPanel → PHP
php artisan key:generate      # solo si APP_KEY está vacía
php artisan migrate --force   # solo con base vacía
php artisan optimize          # config + rutas + vistas en caché
```

Y cada vez que cambies algo: `php artisan optimize:clear`. Con SSH también puedes
olvidarte del zip y subir con `rsync`/`scp`.

---

## 12. Correo (recuperar contraseña)

hPanel → **Correo** → crea el buzón (`no-reply@tudominio.com`) y usa:

```
MAIL_HOST=smtp.hostinger.com
MAIL_PORT=465
MAIL_ENCRYPTION=ssl
MAIL_USERNAME=no-reply@tudominio.com
MAIL_PASSWORD=…
```

(El puerto `587` con `tls` también sirve.) Prueba el flujo completo desde
`/password/reset`: debe llegar el correo y el enlace debe abrir la tarjeta de
"Choose a new password".

---

## 13. Actualizar el sitio en el futuro

1. Sube **solo los archivos que cambian** (por ejemplo `resources/views/…` o `public/js/…`).
2. No hace falta volver a subir `public_html/backend/` (81,7 MB) salvo que cambies AdminLTE.
3. Borra `cancionesartistas/bootstrap/cache/*.php` y `cancionesartistas/storage/framework/views/*.php`
   si los cambios "no se ven".
4. Si añades una migración: `php artisan migrate --force` (o importa el `.sql`).

---

## 14. Problemas típicos en Hostinger

| Síntoma | Causa | Solución |
|---|---|---|
| **500** en `/` | `index.php` sin editar, `.env` ausente o `APP_KEY` vacía | Revisa el paso 5 y el 6 |
| **403 Forbidden** | Falta `.htaccess` (zip sin ocultos) o falta `index.php` | Resube `public/.htaccess` |
| Se ve la **página de bienvenida de Hostinger** | `default.php` / `index.html` en `public_html` | Bórralos (deja `.well-known`) |
| **Sin estilos** | `APP_URL` incorrecto o `backend/` no subido | Corrige `APP_URL` y resube `backend/` |
| `No application encryption key` | `APP_KEY` vacía | `php artisan key:generate --show` y pégala |
| `SQLSTATE[HY000] [2002]` | `DB_HOST` no es `localhost` | Pon `localhost` |
| `SQLSTATE[HY000] [1045] Access denied` | Usuario/clave mal, o sin privilegios | Revisa `uXXXXXXXX_…` y asigna privilegios |
| `419 Page Expired` al enviar formularios | `APP_KEY` distinta entre despliegues o sesiones sin escritura | Fija una `APP_KEY` y revisa permisos de `storage/` |
| `could not be opened … laravel.log` | `storage/` sin escritura | 775 en `storage/` |
| Registro con foto: *"must be an image"* | Falta la extensión `gd` | hPanel → PHP → activa `gd` |
| La foto se sube pero no se ve | `uploads/` sin escritura o ruta distinta | 755/775 en `public_html/uploads/users` |
| `Class "…" not found` | `vendor/` no se subió | Sube `vendor/` o instala con Composer |
| 404 en las rutas bonitas (`/songs`) | `.htaccess` ausente o `mod_rewrite` | Resube `.htaccess` |

---

## 15. Checklist final

- [ ] `php artisan optimize:clear` en local y cachés borradas del paquete
- [ ] `ca-proyecto.zip` y `ca-public.zip` creados (con `.htaccess` dentro)
- [ ] `cancionesartistas/` hermana de `public_html/`
- [ ] `public_html/` solo con el contenido de `public/` (sin `AdminLTE-v3.2.0-master`)
- [ ] `public_html/index.php` con las **3 líneas** apuntando a `../cancionesartistas/`
- [ ] `default.php` / `index.html` de Hostinger borrados (`.well-known` intacto)
- [ ] `.env` creado con `APP_ENV=production`, `APP_DEBUG=false`, `APP_KEY`, `APP_URL` https
- [ ] Base de datos creada, usuario con privilegios y `.sql` importado (o `migrate --force`)
- [ ] Permisos en `storage/`, `bootstrap/cache/` y `public_html/uploads/`
- [ ] SSL instalado y *Force HTTPS* activo
- [ ] Buzón de correo creado y probado desde `/password/reset`
- [ ] Login real, CRUD de canciones/artistas y registro con foto funcionando
- [ ] `composer.json` y `composer.lock` subidos (por si algún día necesitas reinstalar)
