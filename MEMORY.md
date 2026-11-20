# MEMORY.md — Memoria del proyecto Laravel

> Qué se ha visto en clase, qué se decidió y en qué estado está el proyecto.
> **Cómo usarlo:** léelo antes de trabajar. Al terminar una tarea que cambie el esquema, tome una decisión o detecte un error, actualiza la sección correspondiente y añade una línea a la bitácora.
> **Nunca** guardes aquí credenciales, contraseñas ni datos personales.

---

## 1. Avance del curso

Fuentes: *Unidad Temática I — Introducción a Laravel* y *Unidad Temática II — Base de Datos*. Lo visto llega **hasta factories y seeders**.

**Unidad I — Introducción a Laravel**
- [x] Esquema de versiones (principal / menor / parche) y política de soporte (correcciones de errores 18 meses, de seguridad 2 años; versiones LTS)
- [x] Guía de actualización (los apuntes cubren Laravel 11 → 12; **este proyecto corre sobre Laravel 13**: `laravel/framework:^13.17`, PHP `^8.3`, Pest `^4.7`). El procedimiento es el mismo: respaldo, actualizar dependencias, ejecutar pruebas
- [x] Qué es Laravel y por qué usarlo (MVC, Eloquent, Blade, migraciones, autenticación integrada)
- [x] Entorno en Windows: XAMPP, virtual host, variables de entorno (PHP en el PATH), Composer, VS Code, Git, GitHub con VS Code, Node.js, AdminLTE
- [x] Crear un proyecto (`composer create-project` o `laravel new`)
- [x] Configuración: `.env`, `config/app.php`, publicar idioma, limpieza de cachés
- [x] Arquitectura MVC y estructura de directorios
- [x] Autenticación con `laravel/ui`, recordar contraseña, verificación en dos pasos de Google (contraseña de aplicación para SMTP)

**Unidad II — Base de datos**
- [x] Conceptos: tabla, registro, atributo, clave primaria y foránea
- [x] Modelo Entidad-Relación y relaciones (uno a uno, uno a muchos, muchos a muchos, a través de otra tabla)
- [x] Análisis de requerimientos (funcionales, no funcionales, de dominio) y **supuestos** de base de datos
- [x] Configuración de la BD (`.env` y `config/database.php`)
- [x] Migraciones: tipos de datos, partes de una migración, modificar tablas, comandos de ejecución y reversión, 10 ejercicios en clase
- [x] Modelos Eloquent (`$table`, `$primaryKey`, `$fillable`, relaciones)
- [x] **Factories** (`$this->faker` vs `fake()`)
- [x] **Seeders** (`DatabaseSeeder`, `call()`, `migrate:fresh --seed`)

**Aún no cubierto en los apuntes** (no asumir dominio del estudiante): CRUD completo con rutas y controladores, consultas Eloquent avanzadas (`with`, `where`, agregaciones), Blade a fondo, API, pruebas con Pest. **Form Requests tampoco se vieron en clase**, pero desde el **2026-11-06** existen en el repo (`app/Http/Requests/SongRequest.php` y `ArtistRequest.php`) porque el estudiante los pidió.

---

## 2. Decisiones y configuración del proyecto

**Creación del proyecto (respuestas del asistente de `laravel new`)**
- Starter kit: `none` (la autenticación se agrega después con `laravel/ui`)
- Pruebas: **Pest**
- Repositorio Git: sí
- Base de datos: **MySQL**
- Migraciones por defecto: sí
- `npm install` y `npm run build`: sí

**`.env` de desarrollo (solo valores no sensibles)**
```
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost
APP_LOCALE=en
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=en_US
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=CancionesArtistas # nombre real de la base (verificado en el error de conexión); los apuntes usan `laravel12`
DB_USERNAME=root             # usuario por defecto de Laragon/XAMPP
DB_PASSWORD=                 # vacía en local
SESSION_DRIVER=database
QUEUE_CONNECTION=database
CACHE_STORE=database
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=465
MAIL_ENCRYPTION=ssl          # 465 con ssl, o 587 con tls
```
`MAIL_USERNAME`, `MAIL_PASSWORD` y `MAIL_FROM_ADDRESS` se configuran localmente y **no** se documentan aquí. `MAIL_PASSWORD` es una contraseña de aplicación de Google, no la contraseña personal.

Como sesiones, caché y colas usan `database`, las migraciones por defecto crean tablas para ellas además de `users`.

**`config/app.php`**
- `'timezone' => 'America/Bogota'` (antes `'UTC'`)
- `locale` en **inglés** vía `APP_LOCALE=en` (el `.env` ya venía así); `lang/en/` trae `auth`, `pagination`, `passwords` y `validation` de fábrica. `lang/es/` y `lang/es.json` **siguen en el repo pero sin uso** (no se borraron, por si se vuelve al español)

**Versión y entorno real del proyecto (verificado en el repo)**
- Laravel **13.29.0** (`composer.json`: `laravel/framework:^13.17`, PHP `^8.3`); los apuntes ven Laravel 12 → mismos conceptos, versión distinta.
- Ruta real: `C:\laragon\www\CancionesArtistas` con **Laragon** (PHP 8.3.33). El material de clase usa XAMPP y `C:\xampp\htdocs\<proyecto>`.
- En la terminal del agente `php`/`composer` **no están en el PATH**: `C:\laragon\bin\php\php-8.3.33-Win32-vs16-x64` y `C:\laragon\bin\composer\composer.bat`.
- **AdminLTE 3 sí está en `public/backend/`** (desde 2026-10-15): `dist/` (`css`, `img`, `js`) **más `plugins/` como hermano de `dist`** — 2054 archivos / 81,7 MB. Al copiarlo, `plugins` quedó **fuera** de `dist` a propósito: con la estructura original de AdminLTE (`dist/plugins`) las cuatro rutas `asset('backend/plugins/…')` que trae el layout apuntaban a una carpeta inexistente y los assets caían en 404 silencioso (comprobado con `Test-Path` antes de decidir). La **fuente completa** de la plantilla (`public/AdminLTE-v3.2.0-master/`, 2427 archivos / 118 MB, con `docs/`, `pages/`, `build/`, `Dockerfile`, `package-lock.json`) se copió al proyecto el 2026-10-22 para consultarla y quedó **en `.gitignore`**: no se versiona porque duplica el `dist` que de verdad se usa y son 118 MB muertos en el repo.
- **Desde el 2026-10-22 el frontend ya es AdminLTE de punta a punta**: las vistas de `auth/` (`login`, `register`, `passwords/email`, `passwords/reset`) pasaron de la plantilla Bootstrap de laravel/ui a `@extends('layouts.app_authentication')`, y `layouts/app.blade.php` es el **shell del panel** (`content-wrapper`, H1 y breadcrumb incluidos) con 3 partials (`layouts/partials/topbar|sidebar|footer.blade.php`). El `topbar` muestra la foto del usuario (`users.photo` → `public/uploads/users/…`); el `sidebar` tiene el menú Inicio/Canciones/Artistas con la opción activa resaltada; y **existe el CRUD completo** de Songs y Artists (rutas `resource` + `SongController`/`ArtistController` + 10 vistas), construido ese mismo día a petición del estudiante. La autenticación sigue siendo `laravel/ui` (`Auth::routes()`), solo cambió la piel.
- **El panel NO usa Vite**: los dos layouts cargan únicamente los assets locales de AdminLTE con `asset()` (`fontawesome-free`, `icheck-bootstrap`, `jquery.min.js`, `bootstrap.bundle.min.js`, `adminlte.min.js` y `dist/css/adminlte.min.css`). `@vite` se quitó el 2026-10-22 porque **no hay manifest** y lanza 500; ver la bitácora (8) y el art. 8.8.
- **MySQL de Laragon está apagado por defecto** y hay que arrancarlo antes de `migrate:status` o `db:seed` (el 2026-10-01 estaba apagado y bloqueaba todo con `SQLSTATE[HY000]`):
  ```powershell
  Start-Process -FilePath "C:\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysqld.exe" -ArgumentList "--defaults-file=C:\laragon\bin\mysql\mysql-8.4.3-winx64\my.ini" -WindowStyle Hidden
  Start-Sleep -Seconds 6
  ```
  `datadir = C:/laragon/data/mysql-8.4`. El `.pid` de esa carpeta quedó apuntando a otro proceso (obsoleto): no sirve para saber si MySQL corre; usar `Get-Process mysqld` o `Test-NetConnection 127.0.0.1 -Port 3306`.
- Virtual host opcional (si se usa Apache de Laragon): entrada en `C:\Windows\System32\drivers\etc\hosts` (`127.0.0.1 prueba.local`) y bloque `<VirtualHost *:80>` en `C:\laragon\apache\conf\extra\httpd-vhosts.conf` con `DocumentRoot` apuntando a `.../public`.

**Servidor MCP de Laravel Boost (`opencode.json`) — corregido el 2026-11-20**
- El proyecto tiene `opencode.json` **versionado** con un servidor MCP `laravel-boost` (`type: "local"`, `boost.json` con `"mcp": true` y `"agents": ["opencode"]`).
- Hasta el 2026-11-20 el `command` era **`["php", "artisan", "boost:mcp"]`** con `php` **relativo**. Como en este equipo `php` **no está en el PATH** (`where php` no encuentra nada; solo existe `C:\laragon\bin\php\php-8.3.33-Win32-vs16-x64\php.exe`), el proceso hijo **no llegaba a arrancar** y OpenCode reportaba el único síntoma que produce ese caso: **`Connection closed`** (status `failed`). El fallo era **sistemático desde el 2026-10-01**, visible en `~/.local/share/opencode/log/opencode.log` como `mcp connect failed`.
- **Forma correcta (vigente):** ruta **absoluta** del `php.exe` y la estructura **no obsoleta** `mcp.servers` (en OpenCode V2 la forma `mcp.<nombre>` es legacy, y `servers` **no** acepta `enabled`, solo `disabled`):
  ```json
  {"mcp": {"servers": {"laravel-boost": {"type": "local",
    "command": ["C:\\laragon\\bin\\php\\php-8.3.33-Win32-vs16-x64\\php.exe", "artisan", "boost:mcp"]}}}}
  ```
- Verificado el 2026-11-20: `initialize` responde en **405 ms** (muy por debajo del timeout de arranque de 5 s) y, ya con la config nueva, OpenCode **monta las 10 herramientas** de Boost en la sesión; `application-info` devuelve **PHP 8.3 / Laravel 13.29.0 / mysql**. No es un problema de timeout, ni de `boost.json`, ni de `APP_KEY`/`.env`, ni de MySQL (el handshake no toca la BD), ni de credenciales (es stdio local).
- **Riesgos anotados, no resueltos:** (1) `laravel/boost` está en **`require-dev`**, así que un `composer install --no-dev` volvería a romper el MCP (esta vez por comando inexistente); (2) la ruta absoluta es específica de **Windows/Laragon**, así que el `opencode.json` versionado **no es portable** a otra máquina o a PHP de otra ruta — si eso importa, lo idiomático es no versionarlo o documentarlo.

---

## 3. Dominio: canciones y artistas (Songs / Artists / SongsArtists)

> **Nombres del proyecto:** modelos `Song`, `Artist`, `SongArtist`; tablas `songs`, `artists` y `songs_artists` (intermedia).
> Todo lo demás (`facturas`, `clientes`, `productos`…) es solo el caso de estudio de clase → ver **Anexo** al final. Esas tablas **no existen en este repo**.

### 3.1 Esquema real (verificado en `database/migrations/`)

| Tabla | Columnas |
|---|---|
| `artists` | `id`, `name` (index), `genre` null, `bio` text null, `country` null, `image_path` null, `status` boolean default `true`, `registered_by` FK `users` null, timestamps |
| `songs` | `id`, `title` (index), `album` null, `duration_in_seconds` unsigned int null, `release_date` date null, `genre` null, `status` boolean default `true`, `registered_by` FK `users` null, timestamps |
| `songs_artists` | `id`, `song_id` → `songs.id`, `artist_id` → `artists.id`, `producer` null, timestamps. ~~`unique(artist_id, song_id)`~~ → **quitado el 2026-10-02** por la migración `2026_10_02_220639_drop_unique_from_songs_artists_table` |
| `users` | + columna `photo` string null (migración `add_photo_to_users_table` con `Schema::table()`) |

- **Orden:** `artists` y `songs` → `songs_artists` (pivot). `up()`/`down()` simétricos en todas.
- Diferencia con las convenciones del curso: aquí se usan `status`/`registered_by` (snake_case, boolean), no `estado`/`registradopor`. Manda la migración (art. 5.8).

### 3.2 Relaciones Eloquent (proyecto)

| Modelo | Relación | Método |
|---|---|---|
| `Artist` | uno a muchos con `SongArtist` | `songArtists()` → `hasMany(SongArtist, 'artist_id')` |
| `Song` | uno a muchos con `SongArtist` | `songArtists()` → `hasMany(SongArtist, 'song_id')` |
| `SongArtist` | muchos a uno con `Artist` | `artist()` → `belongsTo` |
| `SongArtist` | muchos a uno con `Song` | `song()` → `belongsTo` |

- **Sí hay `belongsToMany`** directo desde el **2026-10-22**: `Song::artists()` y `Artist::songs()` (ambos con `withPivot('producer')->withTimestamps()`), además del `hasMany` hacia el pivot. El pivot `SongArtist` tiene `$incrementing = true` porque `songs_artists` tiene su propio `id`.
- Equivalencias vistas en clase: uno a uno `hasOne`/`belongsTo`; uno a muchos `hasMany`/`belongsTo`; muchos a muchos `belongsToMany`; a través de otra tabla `hasManyThrough`.

### 3.3 Estado y pendientes del proyecto

**Resuelto el 2026-10-01**

- `app/Models/Song.php`: `casts(): array` estaba **sin cuerpo** → error de sintaxis real. `php -l` y `pint --test` lo marcaban, pero `php artisan test` **no** (ninguna prueba carga el modelo). Ahora devuelve `['release_date' => 'date:Y-m-d']`.
- Factories llenadas con **lo mínimo**: solo las columnas `NOT NULL` sin valor por defecto.

  | Factory | Lo que aporta | Por qué no más |
  |---|---|---|
  | `ArtistFactory` | `name` (`unique()->name()`) | `genre`, `bio`, `country`, `image_path` son null; `status` tiene default |
  | `SongFactory` | `title` (`unique()->words(3, true)`) | `album`, `duration_in_seconds`, `release_date`, `genre` son null; `status` tiene default |
  | `SongArtistFactory` | **solo** el fragmento del profesor: `'song_id' => Song::inRandomOrder()->first()->id` + `'artist_id' => Artist::inRandomOrder()->first()->id` | Forma literal que pidió el profesor (2026-10-02). `producer` es null → se omite. Requiere que `songs` y `artists` ya tengan filas |

- `DatabaseSeeder` crea 10 usuarios + **20 `Song` + 20 `Artist` + 200 `SongArtist`** con la línea que pidió el profesor: **`SongArtist::factory(200)->create();`**. Verificado el 2026-10-02 en transacción con *rollback*: exit 0 → **31 / 40 / 40 / 400**, sin error, datos intactos al volver (21 / 20 / 20 / 200).

**Pendiente**

- Modelos con el atributo `#[Fillable([...])]` (Laravel 13) en lugar de la propiedad `$fillable` que pide el art. 2.6 → falta unificar.
- `SongArtist` incluye `status` en su `#[Fillable]`, pero esa columna **no existe** en `songs_artists`.
- `php vendor\bin\pint --test` falla por estilo en **12** archivos (los 3 modelos, `HomeController`, las 4 migraciones, `routes/web.php`, `lang/es/*`). Ninguna factory ni el seeder.

### 3.4 Módulo de inscripciones (Enrollments) — 2026-11-06

| Pieza | Dónde / cómo |
|---|---|
| Rutas | `routes/web.php`: `GET /enrollments` (`enrollments.index`), `GET /enrollments/create` (`enrollments.create`), `POST /enrollments` (`enrollments.store`) y `DELETE /enrollments/{enrollment}` (`enrollments.destroy`). Son **rutas sueltas**, no `Route::resource`, porque no hay show/edit/update |
| Controlador | **No tiene controlador propio**: lo atiende **`ArtistController`** (decisión del 2026-11-06): `enrollments()`, `createEnrollment()`, `storeEnrollment()`, `destroyEnrollment()` + `validarVinculo()` privado |
| Vistas | `resources/views/enrollments/index.blade.php` (una **tarjeta por artista** con sus canciones y un botón **Remove** por vínculo; sin DataTables) y `create.blade.php` (dos `<select>`: `#song_id` y `#artist_id`, con Select2) |
| Modelo | Se reutiliza **`SongArtist`**; **no** se creó un modelo `Enrollment` (sería otro modelo sobre la misma tabla) |
| Enlaces | Sidebar → **Enrollments** (`fas fa-link`) y el pie de la 3.ª `small-box` del `home` («Song–artist links»), que ahora apunta a `enrollments.index` |
| Pruebas | `tests/Feature/EnrollmentTest.php` (6 pruebas) |

- **Duplicados:** `songs_artists` no tiene `UNIQUE` desde el 2026-10-02, así que `store()` comprueba con `exists()` y, si el par ya está, responde con flash `error` («That artist is already linked to that song.»). **No** se usa `sync()`: borraría los demás artistas de la canción.
- **Quitar:** `destroy()` borra **solo la fila** del pivote; la canción y el artista siguen existiendo.
- **Consultas:** `index()` usa `Artist::with('songArtists.song')` (sin N+1) y el `id` propio de `SongArtist` es el que usa la ruta `DELETE`.
- **Verificado 2026-11-06:** `php -l` OK; `route:list --path=enrollments` muestra las 4 rutas; `view:cache` compila las 25 vistas; `php artisan test` → **17 passing / 73 aserciones**; render con datos reales → **20 tarjetas** de artista, **201 botones Remove** (= 201 filas de `songs_artists`), 0 artistas sin canciones y sin texto en español.

---

## 4. Patrones de factories y seeders

> Los ejemplos usan los nombres del **caso de estudio de clase** (sistema de ventas → ver **Anexo**). En este repo los modelos son `Artist`, `Song`, `SongArtist`.

**Factories (`database/factories`)**
- `php artisan make:factory NombreFactory --model=Modelo`, método `definition(): array`.
- Datos de ejemplo vistos: `faker->word()`, `randomFloat(2, min, max)`, `sentence()`, `numberBetween()`, `imageUrl()`, `name()`, `address()`, `phoneNumber()`, `unique()->safeEmail()`, `randomElement([...])`, `date()`.
- `estado` se genera como `'1'`; `registradopor` con `name()`.
- FK con factory relacionada (crea el registro si hace falta): `'cliente_id' => Cliente::factory()`.
- **Reutilizar registros que ya existen** (fragmento del profesor): `'product_id' => Product::inRandomOrder()->first()->id` y `'supplier_id' => Supplier::inRandomOrder()->first()->id`. *(En este repo se usa con `'song_id' => Song::inRandomOrder()->first()->id` / `'artist_id' => Artist::inRandomOrder()->first()->id`, desde el 2026-10-02.)*
- `$this->faker` es lo recomendado dentro de factories; `fake()` es un helper global (útil fuera de clases).

**Seeders (`database/seeders`)**
- `DatabaseSeeder` es el principal; llama a otros con `$this->call([ClienteSeeder::class, ...])`.
- Ejemplo de clase: 3 métodos de pago, 20 productos, 10 clientes; por cliente de 1 a 3 facturas; por factura detalles, total calculado, 1 o 2 pagos y saldo pendiente.
- Atajo: `Producto::factory()->count(20)->create();`
- **Inserción masiva** (fragmento del profesor): tomar los ids con `pluck('id')`, montar `$data` dentro de un `for` y escribirlo todo de una vez con `DB::table('nombre_de_tu_tabla')->insert($data)` → **1 sola consulta**. Si la tabla tiene `timestamps`, agregar `created_at` y `updated_at` a mano: el query builder **no** los rellena (el profesor lo deja en un comentario "descomenta si tu tabla tiene timestamps"). *Este repo **no** lo usa desde el 2026-10-02: manda `Model::factory()->count(N)->create()`; sigue siendo patrón de clase.*

**En este repo (dominio Songs / Artists) — verificado 2026-10-01/02**
- Todo está en el `run()` de `DatabaseSeeder`; no usa `call()`: 10 usuarios, 20 canciones, 20 artistas y 200 asociaciones.
- Las factories nuevas usan `$this->faker` (art. 6.1). `UserFactory` (plantilla de Laravel) usa `fake()` con `unique()->safeEmail()`, por eso el seeder admite repetirse sin chocar con el `unique` de `email`.
- **`SongArtistFactory` contiene únicamente el fragmento del profesor** (forma fijada el 2026-10-02): `'song_id' => Song::inRandomOrder()->first()->id` y `'artist_id' => Artist::inRandomOrder()->first()->id`. Sin lógica adicional, sin `?->`, sin lista de pares.
- **Ese fragmento elige con repetición** → medido, 200 intentos dan **152–162 pares distintos** sobre los 400 posibles. Con la tabla vacía y el `UNIQUE` activo revienta **entre el registro 5 y el 49** (promedio 23 de 200), con `UniqueConstraintViolationException … key 'songs_artists_artist_id_song_id_unique'`.
- **Por eso el `UNIQUE(artist_id, song_id)` se quitó** el 2026-10-02 con la migración **nueva** `2026_10_02_220639_drop_unique_from_songs_artists_table` (`dropUnique`, reversible en `down()`). El estudiante confirmó que **el UNIQUE no lo pidió el profesor**; la migración original no se tocó (art. 5.1).
- **Consecuencia medida:** los pares **sí se repiten** — 400 filas → **286 pares distintos, 114 repetidas**. Es lo que pidió el profesor, no un defecto que haya que corregir.
- **Precondición:** `songs` y `artists` deben tener filas **antes** de la factory; si no, `first()` devuelve `null` y `->id` truena. El seeder las crea antes.
- **El seeder quedó en 4 líneas** (la forma del profesor): `User::factory(10)`, `Song::factory()->count(20)`, `Artist::factory()->count(20)` y `SongArtist::factory(200)->create()`. **Sin bucles, sin `DB::table()->insert()`, sin `createMany()`.**
- **Verificado el 2026-10-02** en transacción con *rollback*: la línea suelta creó **200 filas sin error**; el seeder completo dio exit 0 → **31 / 40 / 40 / 400** y los datos quedaron intactos (21 / 20 / 20 / 200). `php artisan test` → 2 passing; `php -l` y `pint --test` limpios en los archivos tocados.
- **Verificación sin ensuciar la BD:** correr `db:seed` dentro de una transacción con `DB::rollBack()` al final → subió a 40/40/400 con **0 pares duplicados y 0 FK inválidas**, y el *rollback* devolvió 20/20/200. Sirve para probar un seeder completo sin duplicar datos (los `DELETE` masivos no hacen falta).

---

## 5. Comandos aprendidos

| Para qué | Comando |
|---|---|
| Crear proyecto | `composer create-project laravel/laravel nombre` · o `laravel new nombre` (tras `composer global require laravel/installer`) |
| Servidor | `php artisan serve` · `npm run dev` · `composer run dev` |
| Migración / modelo / factory / seeder | `make:migration`, `make:model`, `make:factory --model=`, `make:seeder` |
| Ejecutar migraciones | `migrate` · `migrate:status` · `migrate --pretend` · `migrate --isolated` · `migrate --force` |
| Migración específica | `migrate --path=database/migrations/<archivo>.php` |
| Revertir | `migrate:rollback` (`--step=N`, `--batch=N`) · `migrate:reset` · `migrate:refresh` · `migrate:fresh` |
| Sembrar | `db:seed` · `db:seed --class=<Seeder>` · `migrate:fresh --seed` |
| Idioma | `lang:publish` |
| Caché | `cache:clear` · `config:clear` · `config:cache` · `route:clear` · `view:clear` · `event:clear` · `clear-compiled` · `optimize:clear` |
| Almacenamiento público | `storage:link` |
| Clave de aplicación | `key:generate` |
| Autenticación | `composer require laravel/ui` · `php artisan ui bootstrap --auth` · `npm install` · `npm run dev` |
| Pruebas | `php artisan test` |
| Actualizar Laravel | `composer require laravel/framework:^13.0` · `composer update` (proyecto actual: `^13.17`) |
| Verificar sintaxis | `php -l <archivo>` · `php vendor\bin\pint --test` |

Diferencias clave: `rollback` deshace el último lote; `reset` deshace todas las migraciones; `refresh` las deshace y las vuelve a ejecutar (conserva la tabla `migrations`); `fresh` **borra todas las tablas** y migra de nuevo (solo desarrollo).

---

## 6. Inconsistencias conocidas del material de clase

Al implementar, **corregir** esto y no copiarlo tal cual. (Se refieren al caso de estudio de ventas del **Anexo**.)

1. **Comillas faltantes en migraciones.** Aparecen `$table->string(imagen)`, `string(estado)`, `string(registradopor)`, `string(tipopago)` y `decimal(saldopendiente, 10, 2)`. Los nombres de columna van entre comillas: `string('imagen')`. En `onDelete` la flecha debe ser `->onDelete(...)` (en el texto aparece `>onDelete`, probablemente por la copia del documento).
2. **`precio_unitario` sin columna.** El modelo `Detallefactura` lo incluye en `$fillable` y la factory calcula con él, pero la migración de `detallefacturas` no tiene esa columna. Decidir: agregar la columna con una migración nueva o quitarla del `$fillable`.
3. **Nombres de columna distintos entre migración, factory y seeder.** La migración usa `fechapago` y `saldopendiente`; `PagoFactory` y el seeder de ejemplo usan `fecha_pago` y `saldo_pendiente`. Manda la migración.
4. **Campos obligatorios omitidos en el seeder de ejemplo.** `Detallefactura::create(...)` y `Pago::create(...)` no envían `registradopor` (ni `estado` en `pagos`), que son `NOT NULL` sin valor por defecto: fallaría.
5. **Aleatoriedad frágil en el seeder.** `rand(50, $saldo)` falla si `$saldo` es menor que 50, y `rand(1, 5)` dentro de la condición del `for` se reevalúa en cada vuelta, por lo que el número de detalles no es el esperado. El comentario dice 10 métodos de pago pero el código crea 3.
6. **Mayúsculas inconsistentes en nombres de clase.** Mezcla de `Detallefactura`/`DetalleFactura` y `MetodoPago`/`Metodopago` entre modelos, `use` y factories. Funciona en Windows (sistema de archivos insensible a mayúsculas) y se rompe en Linux/macOS. Elegir una grafía y usarla en todo. Además, Laravel busca por convención `Database\Factories\<Modelo>Factory`, así que el nombre del factory debe coincidir con el del modelo.
7. **Relación mal descrita.** El texto dice "un pago puede tener varios métodos de pago". Lo correcto es: un **método de pago tiene muchos pagos** y cada **pago pertenece a un método**.
8. **`migrate --isolated`.** En los ejercicios se pregunta por una "transacción aislada". Según la documentación de Laravel, la bandera usa un **bloqueo atómico mediante el driver de caché** para evitar que dos servidores ejecuten migraciones a la vez durante un despliegue.
9. **Credenciales reales en los apuntes.** El ejemplo de `.env` de la Unidad I muestra un correo y una contraseña de aplicación con aspecto de reales. No reutilizarlos, y si fueran reales, **revocar esa contraseña de aplicación** y generar otra.

---

## 7. Bitácora

- 2026-10-01 — Se crea `AGENTS.md`, `MEMORY.md` y `CONSTITUTION.md` a partir de las Unidades I y II (hasta factories y seeders).
- 2026-10-01 — Se corrige la versión en los tres archivos: el proyecto corre sobre **Laravel 13.29.0** (`^13.17`), no 12 (los apuntes ven 11 → 12). Se documenta el esquema real de este repo (`songs`, `artists`, `songs_artists`) y se actualiza el entorno real (Laragon en `C:\laragon\www\CancionesArtistas`, no XAMPP).
- 2026-10-01 — El caso de estudio de ventas (`facturas`, `clientes`, `productos`…) se mueve al **Anexo**, para que el cuerpo de `MEMORY.md` describa solo el dominio del proyecto: **Songs / Artists / SongsArtists**.
- 2026-10-01 — Se corrige `app/Models/Song.php` (`casts()` sin cuerpo → error de sintaxis que las pruebas no detectaban), se llenan las 3 factories con lo mínimo necesario y `DatabaseSeeder` pasa a crear **20 canciones, 20 artistas y 200 asociaciones** canción-artista (pares únicos tomados de las 400 combinaciones posibles). Verificado: `php artisan db:seed` → 20/20/200 con 200 pares distintos, `php artisan test` → 2 passing, `php -l` limpio en los 5 archivos tocados. MySQL de Laragon estaba apagado: se arrancó y quedó documentado cómo.
- 2026-10-01 — `SongArtistFactory` pasa de `Song::factory()` (creaba registros nuevos) al **fragmento del profesor**: `Song::inRandomOrder()->first()?->id`, que **reutiliza registros ya existentes**. Se añade `?->` al fragmento original para no chocar con *"property on null"* si la tabla está vacía. Medido: la aleatoriedad libre daría **47 colisiones** de 200 (por `UNIQUE(artist_id, song_id)`), así que el seeder sigue barajando él mismo. Probado el seeder completo **en transacción con rollback**: 40/40/400, **0 duplicados**, y los datos quedaron intactos en 20/20/200. `php artisan test` → 2 passing.
- 2026-10-02 — El `DatabaseSeeder` se reescribe con **la forma del profesor** (`pluck` → `for` → `DB::table()->insert($data)`), sin `foreach`, sin `createMany()`. Dos adaptaciones obligatorias, ambas descubiertas **probando** y no suponiendo: (1) `->random()` revienta por `UNIQUE` → se usa `crossJoin` + `shuffle`; (2) `Song::pluck('id')` a secas traía las canciones de sembradas anteriores y sus pares chocaban con los existentes → se ata a `Song::factory()->count(20)->create()->pluck('id')`. Verificado en transacción con *rollback*: exit 0, 40/40/400, **0 duplicados y 0 FK inválidas**, datos intactos. `pint --test` pasa en seeder y factories (global: 12 archivos, los mismos preexistentes) y `php artisan test` → 2 passing. *(Este apunte quedó **reemplazado** por el siguiente: ese seeder ya no existe.)*
- 2026-10-02 (2) — El estudiante pide usar **la línea del profesor tal cual**: `SongArtist::factory(200)->create();`, porque su profesor le dijo que lo dejara simple por ahora. Se comprueba **antes de escribir nada** (solo lectura) que esa línea no puede funcionar sola: genera 200 instancias con solo **156 pares distintos → 44 repetidos**, y **69** ya estaban en la tabla → `UniqueConstraintViolationException` por `UNIQUE(artist_id, song_id)`. Decisión del estudiante: **la complejidad se muda a `SongArtistFactory` y el seeder queda en la línea del profesor** (ni la BD ni el `UNIQUE` se tocan). La factory arma una `protected static ?array $paresDisponibles` con todos los pares `canción × artista` que aún **no** están en la tabla (`crossJoin` + `reject` + `shuffle`) y entrega el siguiente con `array_shift()`; si se acaban lanza `RuntimeException`. **Se retiró el fragmento `Song::inRandomOrder()->first()?->id`** — era justo lo que producía las repeticiones. Verificado: la línea suelta con la BD en 20/20/200 deja **justo 200 pares libres** → **200 creados, 0 duplicados, 0 FK inválidas**, con las 20 canciones y los 20 artistas repartidos por igual; y el seeder completo en transacción con *rollback* → 40/40/400, 0 duplicados, datos intactos en 20/20/200. `pint --test` pasa en seeder y factories; `php artisan test` → 2 passing. *(Commit `a432e0b`.)* *(Este apunte quedó **reemplazado**: el pool ya no existe.)*
- 2026-10-02 (3) — El estudiante vuelve a traer el fragmento de clase, ahora con los nombres del Anexo: `'song_id' => Product::inRandomOrder()->first()->id,` + `'artist_id' => Supplier::inRandomOrder()->first()->id,`, pidiendo correr los 200 con `SongArtist::factory(200)->create();`. **Se avisa antes de escribir código** (art. 1): el fragmento y el `UNIQUE(artist_id, song_id)` son incompatibles, porque `inRandomOrder()->first()` muestrea **con repetición** y sobre los 400 pares posibles 200 intentos dan **~157 distintos → ~43 repetidos** (medido en este repo: 156 / 44). También se aclara que un `do … while (exists())` dentro de la factory **no** lo salva: `create()` construye las 200 instancias **antes** de insertar, así que no vería los pares del mismo lote — por eso la solución es la lista precalculada. **Decisión del estudiante: mantener el pool.** No cambia el código (ya estaba en esa forma); `Product`/`Supplier` no existen aquí, los modelos son `Song` y `Artist`. Los tres caminos posibles (pool / quitar el `UNIQUE` con una migración nueva / fragmento tal cual y que truene) se le presentaron y eligió el primero. *(Este apunte quedó **reemplazado** por el siguiente: el estudiante volvió sobre la decisión.)*
- 2026-10-02 (4) — El estudiante vuelve con **la instrucción del profesor**: `SongArtistFactory` debe contener **solo** las dos líneas (`'song_id' => Song::inRandomOrder()->first()->id` + `'artist_id' => Artist::inRandomOrder()->first()->id`) y correr con `SongArtist::factory(200)->create();`. Se corre la prueba decisiva **antes de tocar nada**: con la tabla **vacía** y el `UNIQUE` activo, el fragmento revienta **entre el registro 5 y el 49** (10 corridas, promedio 23 de 200) con `UniqueConstraintViolationException`; con la BD real da **152–162 pares distintos de 200**. Se explica por qué al profesor sí le funciona: en el caso de clase `detallefacturas` **no tiene `UNIQUE`** (una factura sí puede repetir un producto), mientras que `songs_artists` sí lo tenía. **El estudiante confirma que el `UNIQUE` no lo pidió el profesor** → se elimina. Acciones: (1) migración **nueva** `2026_10_02_220639_drop_unique_from_songs_artists_table` con `dropUnique(['artist_id','song_id'])` y `down()` que lo restaura — la migración original **no se toca** (art. 5.1); (2) `SongArtistFactory` queda **solo** con las dos líneas del fragmento; (3) `DatabaseSeeder` **no cambia** (ya era la línea literal). Verificado: `php artisan migrate` → DONE y la tabla queda con **solo** `primary(id)`; la línea suelta crea **200 filas sin error** (400 filas → 286 pares distintos, **114 repetidas**, comportamiento esperado ahora); seeder completo en transacción → exit 0, **31/40/40/400**, rollback → 21/20/20/200 intactos; `php artisan test` → 2 passing; `php -l` y `pint --test` limpios. **Deja sin efecto lo que dicen los arts. 6.3 y 6.4 de `CONSTITUTION.md`** sobre unicidad de pares → **enmendados el mismo día** junto con 6.2, 6.6, 2.6 y 5.7 (ver "Enmienda parte 3" en la cabecera).
- 2026-10-02 (5) — El estudiante plantea que el atributo `#[Fillable([...])]` de los modelos podría deberse a que **este proyecto corre en Laravel 13 y el ejemplo del profesor está en Laravel 12**. **Verificado contra el repo oficial de Laravel:** el archivo `src/Illuminate/Database/Eloquent/Attributes/Fillable.php` **devuelve 404 en la rama `12.x` y sí existe en `13.x`** → **la hipótesis es correcta, `#[Fillable]` es nuevo de Laravel 13.** Además se comprueba que el framework lo lee de verdad: `GuardsAttributes::initializeGuardsAttributes()` hace `mergeFillable(resolveClassAttribute(Fillable::class, 'columns') ?? [])`, o sea **fusiona** las columnas del atributo con la propiedad `$fillable` (no la reemplaza). Comprobado en ejecución: `(new Song)->getFillable()` devuelve las 7 columnas declaradas con `#[Fillable]`. **Conclusión:** los modelos **no están mal escritos**; la discrepancia con el art. 2.6 (que pide la propiedad `$fillable`) es una **diferencia de versión**, no un error. Los `Attributes` disponibles en 13 son 22 (`Fillable`, `Guarded`, `Unguarded`, `Hidden`, `Table`, `Connection`, `Appends`, `UseFactory`, `ObservedBy`, …). **Pendiente de enmienda:** arts. 2.6 y 5.7 de `CONSTITUTION.md`. *(Quedaron enmendados el mismo día en la "Enmienda parte 3" de la cabecera.)*
- 2026-10-15 (6) — El estudiante incorpora **AdminLTE 3**: copia `dist` y `plugins` dentro de `public/backend/` y crea `resources/views/layouts/app_authentication.blade.php` con `asset()`. **Se analiza antes de commitear** (art. 9.4): `public/backend` tiene **2054 archivos / 81,7 MB** (~70 MB en plugins). **Hallazgo:** el layout referenciaba `asset('backend/plugins/…')` en **4 lugares** (fontawesome, icheck-bootstrap, jquery, bootstrap.bundle), pero con la estructura copiada los plugins estaban en `public/backend/**dist**/plugins/` → esas 4 rutas daban **404 silencioso** (comprobado con `Test-Path`: 4 `FALTA`, 2 `OK`). La página de login habría quedado sin FontAwesome, sin icheck, sin jQuery y sin Bootstrap, sin ningún mensaje de error. **Decisión del estudiante: mover la carpeta** — `public/backend/dist/plugins` → `public/backend/plugins` (queda como hermano de `dist`, igual que la descripción original), dejando el layout **tal cual**. Con eso las 6 rutas quedan `OK` y `dist/` conserva solo `css`, `img` y `js`. Se anota en los tres documentos: `AGENTS.md` (fila **Frontend** + 2 advertencias nuevas), `MEMORY.md` § (reemplaza el "no existe AdminLTE") y `CONSTITUTION.md` **arts. 8.7 y 8.8** (nuevos: los assets estáticos de plantillas viven en `public/backend/` y no pasan por Vite/npm, se referencian solo con `asset('backend/…')`, y hay que verificar la ruta contra `public/` porque un `asset()` malo no lanza error).
- 2026-10-22 (7) — El estudiante lleva el frontend a **AdminLTE de punta a punta**: reescribe `layouts/app.blade.php` como **shell del panel** (`body.wrapper` → topbar + sidebar + content + footer), crea `layouts/partials/{topbar,sidebar,footer}.blade.php`, reescribe `home.blade.php` como "Panel De Control" con tarjetas `small-box`, y adapta las 4 vistas de autenticación (`login`, `register`, `passwords/email`, `passwords/reset`) a `@extends('layouts.app_authentication')` (caja `login-box` + `card card-outline`). El `topbar` lee `Auth::user()->photo` → `uploads/users/<foto>` y si no hay archivo cae a `backend/dist/img/user2-160x160.jpg`; usa la columna `photo` (`nullable`) de la migración `2026_09_17_130307_add_photo_to_users_table`, y hay una foto de prueba versionada (`public/uploads/users/perro.avif`, 21 KB). También copió la **fuente completa** de AdminLTE a `public/AdminLTE-v3.2.0-master/` (**2427 archivos / 118 MB**: `docs/`, `pages/`, `build/`, `Dockerfile`, `package-lock.json`…). **Se analiza antes de commitear** (art. 9.4) y aparece el mismo tipo de fallo que el 2026-10-15, otra vez: los **15 `<script>`** del panel usaban `asset('plugins/…')` y `asset('dist/…')` **sin el prefijo `backend/`** → los 15 `FALTA` con `Test-Path`, mientras que los `<link>` del `<head>` sí lo llevaban. Sin esos scripts el panel no tendría jQuery ni AdminLTE JS. **Decisiones del estudiante:** (1) **no versionar la fuente de la plantilla** → `/public/AdminLTE-v3.2.0-master` agregado a `.gitignore`; (2) **sí versionar la foto de prueba**; (3) **arreglar únicamente el prefijo `backend/`** de los 15 scripts y dejar todo lo demás tal cual. Quedan **pendientes documentados, no tocados** (en `AGENTS.md`, sección Discrepancias): `backend/plugins/moment/moment.js` y `backend/plugins/jquery-knob/jquery.knob.js` (solo existen sus versiones `.min.js`), `backend/dist/img/logo_audysoft.png` (**no existe** → icono de imagen rota en las 4 vistas de autenticación), el `<link rel="stylesheet" href="{{asset('favicon.ico')}}">` (favicon declarado como hoja de estilos) y `sidebar.blade.php` **vacío** (0 líneas → el panel carga sin menú lateral). Verificado: `git add .` → **10 archivos** — ni `.env`, ni `vendor/`, ni un solo archivo de la fuente de AdminLTE.
- 2026-10-22 (8) — El estudiante pide construir **el frontend completo con AdminLTE**: sidebar fijo con el menú (Inicio, Canciones, Artistas) y la opción activa resaltada según la ruta, topbar con el botón de contraer y el nombre del proyecto, footer con el nombre y el año, contenido con título y breadcrumb, responsive, y el CRUD de Songs y Artists. **Fase 1 (exploración, solo lectura):** la plantilla instalada es **AdminLTE v3.2.0 → Bootstrap 4** (clases `wrapper`, `main-header`, `main-sidebar`, `content-wrapper`), y el repo **no tenía ni rutas, ni controladores, ni vistas de CRUD**: solo `/` (a `welcome`), `Auth::routes()` y `/home`. **Hallazgo bloqueante:** no existía `public/build/manifest.json` ni `public/hot`, así que el `@vite([...])` que traían **los dos layouts** lanza excepción y **todas las páginas daban 500** — incluido el login, o sea que la app era inusable. Como `/public/build` está en `.gitignore`, un `npm run build` tampoco quedaría versionado → se quitó `@vite` y el frontend pasa a usar **solo** los assets locales de AdminLTE (que ya traen Bootstrap 4, así que no se pierde nada). **Decisiones del estudiante:** (1) agregar la relación `BelongsToMany` a `Song::artists()` y `Artist::songs()` (antes solo existía el `hasMany` al pivote, que no sirve para el selector N:M); (2) `/` redirige a `home` y todo el panel va bajo `Route::middleware('auth')`; (3) el campo `producer` del pivote **se omite** en el formulario. **Archivos creados/modificados:** `routes/web.php` (2 `Route::resource`), `SongController` y `ArtistController` (validación en un método privado `validar()`, `sync()` para el N:M y **`detach()` antes de `delete()`** porque `songs_artists` tiene llave foránea sin `onDelete`), `HomeController` (pasa `$totalCanciones`, `$totalArtistas`, `$totalAsociaciones`), los 3 partials del panel —`sidebar.blade.php` estaba **vacío** y ahora tiene el menú con `request()->routeIs()`—, `partials/mensajes.blade.php` (flash + `$errors`), 10 vistas CRUD con `songs/form` y `artists/form` compartidos, y `home.blade.php` con conteos reales. Además `AppServiceProvider` llama a `Paginator::useBootstrapFour()`: sin eso, `->links()` genera las clases de **Tailwind** que vienen por defecto en Laravel y la paginación sale sin estilos en AdminLTE. **Corrección de un fallo propio, antes de que nadie lo notara:** los métodos de `ArtistController` recibían `Artist $artista`, pero `Route::resource('artists', …)` genera el parámetro **`{artist}`** y el **binding implícito empareja por nombre** → el objeto habría llegado como texto y `->load()` habría tronado. **Verificación:** `php -l` OK en 7 archivos; `php artisan view:cache` compila las 22 vistas sin error; `route:list` muestra las 14 rutas del panel; y `php artisan test` → **11 passing / 47 aserciones** (nuevo `tests/Feature/CrudTest.php`, que renderiza las 8 páginas del panel y prueba el CRUD completo sobre sqlite; `ExampleTest` se actualizó porque `/` ya no devuelve 200). Assets verificados uno a uno con `Test-Path`: **solo falta `backend/dist/img/logo_audysoft.png`**, que sigue siendo pendiente del estudiante. MySQL estaba apagado y no se arrancó, así que **no hubo prueba en vivo**: queda pendiente `php artisan serve`.
- 2026-10-23 — **El panel se cortaba con el sidebar**: el bloque `<div class="content-wrapper">` (con su `content-header` del H1 y el breadcrumb) había desaparecido de `layouts/app.blade.php` en un cambio sin commitear, y además sobraba un `</div>`. Sin esa clase, AdminLTE no aplica `.sidebar-mini .content-wrapper { margin-left: 250px }` y el contenido se dibuja **debajo del sidebar fijo**. **Se restauró el marco** (`wrapper` → topbar + sidebar + `content-wrapper` → footer) y el HTML quedó balanceado (`<div>` 26/26). Verificado con `php artisan serve` real, logueándose por HTTP: `/home`, `/songs`, `/artists`, `/songs/create`, `/artists/create` y `/songs/1/edit` responden **200** con `content-wrapper` y `content-header`; `php artisan test` → **11 passing / 46 aserciones**. **Ojo:** la portada `/` volvió a mostrar `welcome` con `->middleware('guest')` (decisión del estudiante), así que `ExampleTest` se ajustó a ese comportamiento. También se volvió a quitar `@vite` de `app_authentication.blade.php`: con `public/hot` presente funcionaba, pero el login se caía (**500**) en cuanto se detenía `npm run dev`.
- 2026-11-05 — El estudiante entrega **tres archivos JS** (`table.js`, `selectors.js`, `select2.js`) y unas líneas de `<script>`/`<link>` para integrarlas en `layouts/app.blade.php`. **Verificaciones previas:** (1) los tres estaban en `C:\Users\DAVID\Downloads`; (2) `public/backend/plugins/select2/` **ya traía Select2 4.0.13** y el descargado era **4.0.3** → se decidió con el estudiante **no copiarlo** y cargar el del plugin, para no pisar `$.fn.select2`; (3) **DataTables no se cargaba en ningún sitio**, así que `table.js` habría fallado con *"DataTable is not a function"* en todas las páginas → se añadieron los CSS/JS de `datatables`, `datatables-bs4` y `datatables-responsive` (ya estaban en `plugins/`); (4) **ninguna vista usaba `id="example1"`** → se puso en las tablas de `songs/index` y `artists/index`. **Copiados tal cual** (MD5 idéntico al origen): `dist/js/table.js` (1138 B) y `dist/js/selectors.js` (3875 B). **`layouts/app.blade.php`:** en el `<head>` van los CSS de DataTables y el bloque Select2 (`select2.min.css`, `select2-bootstrap4.min.css` y `dist/css/select2.css`, este último **inexistente**); antes de `@stack('scripts')` quedan jQuery → Bootstrap → AdminLTE → DataTables → **`select2.min.js`** → `table.js` → `selectors.js`. **Paginación:** `SongController::index()` y `ArtistController::index()` pasaron de `paginate(10)` a **`get()`**, y las vistas ya no tienen `->links()`, para no tener dos paginaciones (DataTables pagina en el navegador). `table.js` sobre un jQuery vacío es un **no-op** (usa `this.each`), así que no rompe las páginas sin tabla. **Verificado con `artisan serve` real:** `/songs` y `/artists` en **200**, con `id="example1"` y sin `page-link`; el orden real de los `<script>` es el esperado; de 18 assets, **17 responden 200** y el único 404 es `backend/dist/css/select2.css`. `php artisan test` → **11 passing / 46 aserciones**; `php -l` OK en los dos controladores. **Pendientes:** conseguir `dist/css/select2.css` o quitar esa línea; `selectors.js` referencia ~54 ids de otro proyecto y **ninguno existe aquí** (el único `<select>` es `#artist_ids`, que hoy **no** recibe Select2); `AppServiceProvider` conserva `Paginator::useBootstrapFour()` ya sin uso.
- 2026-11-05 (2) — El estudiante pide **poner toda la interfaz en inglés** (no quedaba español visible). **Inventario previo:** ~147 cadenas en 21 vistas, 6 mensajes flash en 2 controladores y 11 cadenas de DataTables en `table.js` (Select2 no tenía placeholders y los 404/500 ya usan las vistas de Laravel, en inglés). **Hallazgo importante:** `.env` **ya tenía `APP_LOCALE=en`** y la validación ya salía en inglés; `MEMORY.md` decía `es` y estaba desactualizado, se corrigió. **Decisión:** texto fijo en inglés en las vistas (no se pasó a `__()`), que es como estaba hecho el proyecto y no toca la estructura. **Traducido:** las 21 vistas (listados, formularios, detalles, `home`, `welcome`, login/registro/recuperación, sidebar, topbar, footer, breadcrumbs, `<html lang="en">`), los 6 flash («Song created/updated/deleted successfully.», «Artist …») y el bloque `language` de `table.js` («Show _MENU_ entries», «Search:», «Previous/Next»…). **Lo que se dejó en español a propósito:** comentarios de código, nombres de variables (`$cancion`, `$artista`), la marca **CancionesArtistas**, los datos de la BD y los `.md`. **Verificación:** `view:cache` compila las 23 vistas, `php -l` OK, `php artisan test` → **11 passing / 46 aserciones**; con `artisan serve` real se revisaron `/`, `/login`, `/register`, `/home`, `/songs`, `/artists`, `/songs/create`, `/artists/create`, `/songs/{id}`, `/songs/{id}/edit`, `/artists/{id}` (todas 200 y sin español) y se comprobó en vivo el error «The title field is required.» y los flash de crear/borrar (se borró la canción de prueba). Grep final en `resources/views`, `app/` y `public/backend/dist/js` sin coincidencias visibles. **Pendientes:** el módulo de **Inscripciones** sigue sin implementar (solo hay plan); `welcome.blade.php` carga **Tailwind por CDN**, contra la regla de no usar CDN.
- 2026-11-06 — El estudiante pregunta **por qué «la tabla intermedia muestra lo mismo que la tabla `songs`»**. **Diagnóstico:** no era un problema de datos, sino de navegación. La 3.ª `small-box` del home contaba bien (`SongArtist::count()`), pero su enlace estaba fijo a `route('songs.index')` y el módulo del pivote **no existía** → al pulsarla se volvía a la tabla de canciones. **Datos reales medidos en MySQL:** `songs` = **21**, `artists` = **20**, `songs_artists` = **201** (201 pares distintos, **0 duplicados**). El desglose cuadra: 20/20/200 del seeder + **1 canción creada desde el formulario** (`id 141`, «505») con su vínculo → 21 y 201. **Decisión del estudiante:** construir el módulo **Enrollments** (término elegido el 2026-11-05) en lugar de quitar el enlace. **Creado:** `EnrollmentController` (4 acciones + `validar()`), **4 rutas sueltas** en `routes/web.php`, `enrollments/{index,create}.blade.php`, entrada **Enrollments** en el sidebar, `#song_id`/`#artist_id` añadidos a `selectors.js`, enlace de la tarjeta del home corregido a `enrollments.index` y `tests/Feature/EnrollmentTest.php` (6 pruebas). **Verificado:** `php -l` OK, `route:list --path=enrollments` con las 4 rutas, `view:cache` compila 25 vistas, `php artisan test` → **17 passing / 73 aserciones**, y render con los datos reales → **20 tarjetas**, **201 botones Remove**, 0 artistas sin canciones, sin texto en español. **No** se tocó ninguna migración ni la tabla, y **no** se creó un modelo `Enrollment` (se reutiliza `SongArtist`).
- 2026-11-06 (2) — El estudiante pide **sacar la validación de `SongController` y `ArtistController`** y llevarla a **Form Requests** en `app/Http/Requests/`. **Creados:** `SongRequest` (7 reglas, incluidas `artist_ids` y `artist_ids.*` → `exists:artists,id`) y `ArtistRequest` (5 reglas), los dos con `authorize(): true` porque el grupo de rutas ya está detrás de `middleware('auth')`. **Cambios en los controladores:** `store(SongRequest $request)` y `update(SongRequest $request, Song $song)` (igual en `ArtistController`) usan **`$request->validated()`**; se borró el método privado `validar()` y el `use Illuminate\Http\Request`, que ya no se usaba. **`EnrollmentController` conserva su `validar()`** (2 reglas): no estaba en el pedido. **Verificado:** `php -l` OK en los 4 archivos, `pint --test` limpio en `app/Http/Requests` y los dos controladores, y `php artisan test` → **17 passing / 73 aserciones** (idéntico a antes: la prueba de validación sigue pasando, así que el Form Request redirige igual que `$request->validate()`). **Nota de clase:** los Form Requests **no se han visto** en el curso; se añadieron a petición explícita del estudiante (art. 4.2), así que conviene explicar qué hacen si se pregunta.
- 2026-11-06 (3) — El estudiante pide que las dos Form Requests queden **con la forma exacta del material de clase**: reglas en **texto** (`'required|string|max:255'`, `'nullable|array'`) y un **`if (request()->isMethod('post')) { return [...]; }`** con un `return` final para PUT/PATCH. Se reescribieron `SongRequest` y `ArtistRequest` así. Las reglas de las dos ramas son **idénticas** porque ni `songs.title` ni `artists.name` son columnas únicas (en el ejemplo del profesor el POST usa `unique:actividads,nombre` y el PUT iría con `Rule::unique(...)->ignore(...)`); se dejó un comentario explicándolo. **Verificado:** `php -l` OK en los dos archivos, `pint --test app/Http/Requests` limpio y `php artisan test` → **17 passing / 73 aserciones**.
- 2026-11-06 (4) — El estudiante pide que **la tabla intermedia no tenga controlador propio** y se maneje desde los controladores existentes (como el ejemplo de facturas/detallefacturas del material). **Decisión (opción elegida por el estudiante):** todo en **`ArtistController`**, porque la página está agrupada por artista. **Movido:** `enrollments()`, `createEnrollment()`, `storeEnrollment()`, `destroyEnrollment()` y el privado `validarVinculo()` pasan de `EnrollmentController` a `ArtistController`; **`EnrollmentController.php` se borró**. **Rutas:** mismos nombres (`enrollments.index/create/store/destroy`), ahora apuntando a `ArtistController`; **no** se usó `Route::resource` porque no hay show/edit/update. **Sin cambios:** las 2 vistas (`resources/views/enrollments/`), el sidebar, el enlace del home y las 6 pruebas (usan nombres de ruta, no clases). **Verificado:** `php -l` OK, `route:list --path=enrollments` muestra las 4 rutas con `ArtistController@…`, `pint --test` limpio y `php artisan test` → **17 passing / 73 aserciones**.
- 2026-11-06 (5) — El estudiante pide añadir el **botón «Ver»** del material (el `btn btn-warning btn-sm` + `fa-eye` de `actividads`) «donde debería ir». En `songs/index` y `artists/index` **ya existía** desde el 2026-10-22, así que se añadió al único listado que no lo tenía: **`enrollments/index`**, un botón por vínculo que abre `songs.show` de esa canción (con `@if ($vinculo->song)` por si el vínculo quedara huérfano). Se usó **`btn-info`** y `title="View"` —no `btn-warning`/«Ver»— porque en este panel el amarillo es *Edit* y la interfaz va en inglés. **Verificado:** `view:cache` compila, `php artisan test` → **17 passing / 73 aserciones** y render con datos reales → 201 vínculos, **201 botones View**, 201 Remove.
- 2026-11-06 (6) — El estudiante pide dejar los `show()` de `SongController` y `ArtistController` **con la forma del material**: `public function show($id)` + `Modelo::with([...])->findOrFail($id)` + `compact(...)`. Se cambiaron los dos (antes usaban **binding implícito** `show(Song $song)` y un `load('artists')`). **Ojo:** el `show($id)` **no** lleva type-hint, así que Laravel **ya no sustituye el modelo** y pasa el valor de `{song}`/`{artist}` por posición; funciona igual porque Laravel pasa los parámetros de ruta en orden. `findOrFail()` da el mismo 404 que el binding. `edit`, `update` y `destroy` **siguen con binding** (`Song $song`), a propósito: no se pidió cambiarlos. **Verificado:** `php -l` OK, `pint --test` limpio, `php artisan test` → **17 passing / 73 aserciones** (`CrudTest` renderiza `songs.show` y `artists.show`).
- 2026-11-06 (7) — El estudiante pide rehacer **`songs/show` y `artists/show`** con el diseño de su otro proyecto: `card` con `card-header bg-secondary`, los datos en **filas de grid** con `<label>` + `<p>` (uno por campo), y `card-footer` con un botón **`btn btn-danger btn-block btn-flat`** para volver. **Adaptaciones obligatorias:** (1) **no** se repite el `content-wrapper` / `content-header` / `section.content` porque `layouts/app` ya los pone (habría quedado un wrapper dentro de otro); (2) **no** se usa `@include('layouts.partial.msg')` porque el layout ya incluye `partials.mensajes`; (3) se quitaron las clases que **no existen en AdminLTE 3 / Bootstrap 4** del ejemplo (`panel panel-primary`, `panel-body`, `label-floating`, `control-label`, `col-xs-*`); `btn-flat` **sí** existe en el CSS de AdminLTE. El `@yield('title')` del `card-header` **funciona** (`@section('title', $song->title)` lo imprime), pero se cambió por un texto fijo **«Song details» / «Artist details»** porque el H1 del layout ya muestra el título y salía dos veces. Se conservaron el botón **Edit** del header y los badges con enlace a `artists.show` / `songs.show`. **Verificado:** `view:cache` compila; render con datos reales → **1** `content-wrapper`, **1** `content-header`, **7** campos `label`/`p` en cada vista y el título correcto en el header; `php artisan test` → **17 passing / 73 aserciones**.
- 2026-11-06 (8) — A petición del estudiante se quitan los **dos 404 conocidos** y se apaga MySQL. **(1)** `layouts/app.blade.php`: se borra el `<link>` a `backend/dist/css/select2.css` (el archivo no existe; **no** se sustituye por otro CSS). **(2)** las 4 vistas de autenticación (`login`, `register`, `passwords/email`, `passwords/reset`): se borra el bloque `card-header text-center` con el `<img>` a `backend/dist/img/logo_audysoft.png`, así que la caja empieza directo en `card-body`; queda un comentario avisando de que el logo sigue sin existir. **(3)** MySQL detenido con `mysqladmin shutdown` (verificado: sin `mysqld` y puerto 3306 cerrado). **Verificado:** `view:cache` compila, las 4 vistas renderizan sin `card-header` ni `logo_audysoft`, **0** referencias a esos dos assets en `resources/views` y `php artisan test` → **17 passing / 73 aserciones** (sqlite `:memory:`, sin MySQL).
- 2026-11-19 — El profesor le pasa al estudiante la forma **`if (request()->isMethod('post')) { … } elseif (request()->isMethod('put')) { … }`** para las Form Requests, con `unique:tabla,columna` al crear y **`unique:tabla,columna,' . $this->route('param')`** al editar. Se aplicó a `SongRequest` y `ArtistRequest`: `title` → `unique:songs,title` y `name` → `unique:artists,name`, con `elseif (put || patch)` y un `return []` final por si llegara otro verbo. **Diferencia importante con el material:** aquí la ruta usa **binding**, así que `$this->route('song')` devuelve el **modelo `Song`**, no el id → hay que escribir **`->id`** (si se concatena el modelo tal cual, `Model::__toString()` mete el JSON y la regla se rompe). **No se copió el `regex:/^[\pL\s\-]+$/u`** del material: rechazaría títulos reales como «505» (canción que ya existe en la BD) o «Guns N' Roses»; si el estudiante lo quiere solo para `artists.name`, se añade. **Ojo:** las columnas `songs.title` y `artists.name` **no tienen índice UNIQUE** en la BD (las migraciones las dejaron como `index`), así que la regla valida **solo el formulario**; para blindarlo haría falta una migración nueva. El `elseif` venía **duplicado** en el mensaje del estudiante: se aplicó una sola vez. **Verificado** con una prueba temporal (ya borrada): crear con título/nombre repetido → error; editar sin cambiar el valor → pasa; editar con el valor de otro registro → error. `php artisan test` → **17 passing / 73 aserciones**; `pint` corrigió el espaciado del `.` (`concat_space`) a la forma de Laravel.
- 2026-11-19 (2) — El estudiante avisa de que el profesor dice que **`old()` va solo en el formulario de crear, no en el de editar**. Como aquí `create` y `edit` **comparten partial**, los dos (`songs/form` y `artists/form`) calculan **`$editando = isset($song)`** (o `isset($artist)`) y cada campo queda `{{ $editando ? $song->title : old('title') }}`. **Efecto secundario bueno:** se arregla el bug que traía `songs/form` (usaba `$cancion`, que nadie le pasaba, y por eso el formulario de edición salía **vacío** y el checkbox *Active* siempre marcado). **Contrapartida de la regla del profesor:** si la validación falla al editar, el formulario vuelve a los valores de la BD y **se pierde lo que el usuario escribió** (con `old()` se conservaba). **Verificado** con una prueba temporal (ya borrada): en `edit` se ven los 6 campos de la canción y los 6 del artista (incluida la fecha formateada `Y-m-d` y el bio) y el checkbox sale desmarcado si el registro está inactivo; en `create` los campos van vacíos y el checkbox marcado. `php artisan test` → **17 passing / 73 aserciones**.
- 2026-11-19 (3) — El estudiante pide que en **`songs/edit`** los artistas se elijan con una **barra desplegable**. El `<select name="artist_ids[]">` **ya existía** (lista múltiple con `size="6"` y el texto «Hold Ctrl…»), así que se convirtió en **Select2**: se añadió **`#artist_ids`** al final de `dist/js/selectors.js` con `placeholder: "Select the artists"` y `width: '100%'` (**sin `allowClear`**, que no aplica a `multiple`) y en `songs/form` se quitó `size="6"` y se cambió el texto de ayuda. **Ojo:** el partial es **compartido**, así que el desplegable sale igual en `create` y en `edit` (no solo en edit). Sigue enviando un **array** (`artist_ids[]`), así que `sync()` del controlador no cambia. **Verificado:** `node --check` del JS OK, `view:cache` compila, render con 3 artistas y 2 asociados → `<select multiple>` con **3 opciones y 2 marcadas**, y `php artisan test` → **17 passing / 73 aserciones**. **No se pudo ver el aspecto en un navegador real** (MySQL apagado y sin navegador conectado).
- 2026-11-20 — El estudiante reporta que el componente **`laravel-boost`** de OpenCode está en **`failed`** con error **`Connection closed`** (`mcp.servers.laravel-boost`). **Diagnóstico (sin tocar código):** la config del proyecto usaba `"command": ["php", "artisan", "boost:mcp"]` y en este equipo **`php` no está en el PATH** (`where php` → «no se pudo encontrar ningún archivo»; el binario está en `C:\laragon\bin\php\php-8.3.33-Win32-vs16-x64\php.exe`), así que el spawn fallaba con el equivalente a `ENOENT` y el transporte stdio se cerraba → `Connection closed`. **Reproducido en la terminal:** `php artisan boost:mcp` → «El término 'php' no se reconoce…». **Descartado con pruebas:** el paquete existe (`vendor/laravel/boost`, `boost:mcp` en `artisan list`), `boost.json` está bien (`"mcp": true`), **no** es timeout (`initialize` con la ruta absoluta tarda **405 ms** frente a 5 s), **no** es `APP_KEY`/`.env` ni MySQL (el handshake no toca la BD) ni credenciales (stdio local). El log de OpenCode (`~/.local/share/opencode/log/opencode.log`) mostraba el mismo `mcp connect failed` **desde el 2026-10-01**, o sea desde que se añadió la config: nunca funcionó. **Decisión del estudiante: opción A.** `opencode.json` pasa a `mcp.servers.laravel-boost` (forma no obsoleta de OpenCode V2) con la **ruta absoluta** del `php.exe`; se quita `enabled` porque `mcp.servers` solo admite `disabled`. **Verificado en vivo:** JSON válido, el binario existe, y tras el cambio OpenCode **conecta el servidor** y expone sus **10 herramientas**; `application-info` devuelve **PHP 8.3 / Laravel 13.29.0 / mysql**. **Riesgos anotados:** `laravel/boost` está en **`require-dev`** (un `--no-dev` lo rompería) y la ruta absoluta hace que el `opencode.json` **versionado no sea portable** a otra máquina o a otra ruta de PHP. No se tocó ningún archivo de la aplicación.

---

## Anexo — Caso de estudio de clase: sistema de ventas

> **Material de clase, no existe en este repo.** Sirve para practicar migraciones, relaciones, factories y seeders con nombres distintos a los del proyecto (`songs`, `artists`, `songs_artists`).

### A.1 Supuesto documentado en clase

- **Hallazgo:** el cliente pidió "registrar ventas", pero se observó que se manejan **ventas a crédito** y la factura tenía un campo de saldo pendiente.
- **Supuesto:** el sistema debe contemplar ventas a crédito.
- **Implicación:** campos `tipopago` y `saldopendiente` en `facturas`, y tablas nuevas `metodopagos` y `pagos` (abonos a una factura).

### A.2 Esquema (según los apuntes)

| Tabla | Columnas |
|---|---|
| `productos` | `id`, `nombre` string, `precio_venta` decimal(8,2), `precio_compra` decimal(8,2), `descripcion` text null, `stock` integer, `imagen` string, `estado` string, `registradopor` string, timestamps |
| `clientes` | `id`, `nombre`, `direccion`, `telefono`, `email` string **unique**, `estado`, `registradopor`, timestamps |
| `facturas` | `id`, `fecha` date, `total` decimal(10,2), `cliente_id` → `clientes.id`, `tipopago` string (contado / crédito), `saldopendiente` decimal(10,2) null, `estado`, `registradopor`, timestamps |
| `detallefacturas` | `id`, `factura_id` → `facturas.id` (**cascade**), `producto_id` → `productos.id`, `cantidad` integer, `subtotal` decimal(10,2), `registradopor`, timestamps. *No tiene `estado`.* |
| `metodopagos` | `id`, `nombre` (efectivo, tarjeta, transferencia…), `descripcion` text null, `estado`, `registradopor`, timestamps |
| `pagos` | `id`, `factura_id` → `facturas.id` (**cascade**), `fechapago` date, `monto` decimal(10,2), `metodopago_id` → `metodopagos.id` (**restrict**), `estado`, `registradopor`, timestamps |

**Orden de creación (por dependencias):** `clientes`, `productos`, `metodopagos` → `facturas` → `detallefacturas`, `pagos`.

### A.3 Relaciones Eloquent

| Modelo | Relación | Método |
|---|---|---|
| `Producto` | uno a muchos con `Detallefactura` | `detallefacturas()` → `hasMany(..., 'producto_id')` |
| `Cliente` | uno a muchos con `Factura` | `facturas()` → `hasMany(..., 'cliente_id')` |
| `Factura` | muchos a uno con `Cliente` | `cliente()` → `belongsTo` |
| `Factura` | uno a muchos con `Detallefactura` | `detallefacturas()` → `hasMany(..., 'factura_id')` |
| `Detallefactura` | muchos a uno con `Factura` y `Producto` | `factura()`, `producto()` → `belongsTo` |
| `MetodoPago` | uno a muchos con `Pago` | `pagos()` → `hasMany(..., 'metodopago_id')` |
| `Pago` | muchos a uno con `Factura` y `MetodoPago` | `factura()`, `metodoPago()` → `belongsTo` |

Equivalencias generales vistas en clase: uno a uno `hasOne`/`belongsTo`; uno a muchos `hasMany`/`belongsTo`; muchos a muchos `belongsToMany`; a través de otra tabla `hasManyThrough`.

**Ejemplo de modificación de tabla existente:** migración `add_photo_to_users_table` (sí existe en este repo) que usa `Schema::table('users', ...)` para agregar `photo` (string, nullable) en `up()` y `dropColumn('photo')` en `down()`.
