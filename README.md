# Productos CRUD — CodeIgniter 3

CRUD de productos (crear, listar, editar, eliminar) hecho con CodeIgniter 3
+ Query Builder + vistas PHP nativas, usando MySQL/MariaDB como base de
datos y Bootstrap 5 (vía CDN) para el estilo. Es el mismo CRUD y la misma
tabla `productos` que la versión de Laravel (`../laravel-productos-crud`)
— sirve para comparar cómo resuelve cada framework exactamente lo mismo.

## Requisitos

- PHP 8.1 o superior (probado también en 8.5)
- Composer
- MySQL o MariaDB corriendo localmente (o accesible por red)

## 1. Instalar dependencias

Si clonaste el proyecto sin la carpeta `vendor/`, instala las dependencias
con Composer (incluye el propio núcleo de CodeIgniter vía
`codeigniter/framework` y `vlucas/phpdotenv` para las variables de
entorno):

```bash
composer install
```

## 2. Configurar las variables de entorno (`.env`)

A diferencia de la instalación estándar de CodeIgniter 3 (que trae los
datos de la BD escritos directamente en `application/config/database.php`),
este proyecto se modificó para leer la configuración desde un archivo
`.env` en la raíz — el mismo enfoque que usa Laravel. La carga ocurre en
`index.php` (busca `.env` y lo carga con `vlucas/phpdotenv` antes de que
arranque el framework).

Copia la plantilla y edítala con los datos de **tu** MySQL/MariaDB local:

```bash
cp .env.example .env
```

```env
DB_HOSTNAME=localhost
DB_USERNAME=root
DB_PASSWORD=
DB_DATABASE=productos_crud
```

`application/config/database.php` ya está modificado para leer estas
variables con `getenv()`; si no existe `.env`, cae en los valores por
defecto (`localhost` / usuario y contraseña vacíos).

## 3. Crear la base de datos y la tabla

Importa el script incluido, que crea la base de datos y la tabla
`productos` (misma estructura que la versión Laravel):

```bash
mysql -u root -p < database/schema.sql
```

O ejecuta manualmente:

```sql
CREATE DATABASE IF NOT EXISTS productos_crud;
USE productos_crud;

CREATE TABLE IF NOT EXISTS productos (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    precio DECIMAL(10,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP NULL DEFAULT NULL,
    updated_at TIMESTAMP NULL DEFAULT NULL
);
```

## 4. Levantar el servidor

```bash
php -S localhost:8000
```

Abre
[http://localhost:8000/index.php/productos](http://localhost:8000/index.php/productos)
en el navegador.

> CodeIgniter 3 no reescribe la URL para quitar `index.php` a menos que
> configures un `.htaccess` con mod_rewrite (como harías en un hosting
> real con Apache). Para este demo local con el servidor embebido de PHP,
> `index.php` en la URL es lo esperado.

## Estructura relevante

- `application/models/Producto_model.php` — Query Builder (`insert`,
  `update`, `delete`, `get`).
- `application/controllers/Productos.php` — controlador con las acciones
  del CRUD (`index`, `crear`, `editar`, `eliminar`).
- `application/views/productos/` — vistas (`index`, `crear`, `editar`).
- `application/views/templates/` — `header`/`footer` compartidos con
  Bootstrap 5 vía CDN.
- `application/config/routes.php` — `productos` como controlador por
  defecto.
- `database/schema.sql` — script de creación de la base de datos y tabla.

## Notas

- El código no usa tipado estricto en los métodos del modelo/controlador
  a propósito — es tipado ligero, como se ve típicamente en proyectos
  CodeIgniter 3.
- Los formularios usan los helpers de formulario de CI3 (`form_open`,
  `form_input`, `form_label`) y la librería `form_validation`, en vez de
  HTML plano — es el equivalente conceptual del `FormRequest` de Laravel.
- Se activó `$config['csrf_protection'] = TRUE` en
  `application/config/config.php` para que los formularios incluyan token
  CSRF automáticamente (vía `form_open()`), igual que `@csrf` en Blade.
- CodeIgniter 3 es un framework legado que predata PHP 8.2: en PHP 8.2+
  vas a ver avisos de "deprecated" por el uso de propiedades dinámicas en
  su núcleo. Ya se ajustó `index.php` para ocultar ese ruido puntual en el
  entorno `development` (`error_reporting(E_ALL & ~E_DEPRECATED)`) — el
  resto de errores sigue mostrándose con normalidad.
- Si ves "A Database Error Occurred — Unable to connect to your database
  server", es porque MySQL/MariaDB no está corriendo o los datos del
  `.env` no coinciden con tu instalación local — no es un bug del CRUD.
- Al correr `composer install` puede aparecer un error inofensivo de un
  script (`sed: invalid command code v`) al instalar una dependencia de
  testing (`vfsstream`) — es un script pensado para Linux/GNU `sed` que
  falla en macOS (BSD `sed`); no afecta a la aplicación en sí.

## 🧪 Ejercicio de práctica — antes de arrancar el proyecto

**Modalidad**: por equipo — para los equipos a los que les tocó **CodeIgniter 3**
en el proyecto integrador "Oficina del Agua".
**Entrega**: sábado 22 de agosto (antes de pasar a la Semana 2 — desarrollo del
proyecto).

### Objetivo

Esta carpeta es el ejemplo, no el ejercicio. La prueba de concepto es que tu
equipo tome esta misma estructura como plantilla y construya, desde cero, un
CRUD completo (crear, listar, editar, eliminar) para una **entidad distinta**
de `productos` — para practicar el framework con las manos antes de que el
esfuerzo real se vaya al proyecto.

### Qué tabla elegir

Elige una entidad simple relacionada con "Oficina del Agua" — no hace falta
que sea una de las tablas finales del proyecto ni que el modelo de datos sea
definitivo, solo que sirva para practicar el flujo completo. Por ejemplo:
`clientes`, `contadores` o `tarifas`.

### Pasos (siguiendo el mismo patrón que `productos`)

1. Diseña la tabla nueva y agrégala a un script SQL propio (por ejemplo
   `database/schema_<entidad>.sql`).
2. **Modelo**: crea `application/models/<Entidad>_model.php` usando Query
   Builder (`insert`, `update`, `delete`, `get`) — copia
   `Producto_model.php` como punto de partida y adapta los campos.
3. **Controlador**: crea `application/controllers/<Entidad>.php` con las
   mismas acciones que `Productos.php` (`index`, `crear`, `editar`,
   `eliminar`).
4. **Vistas**: crea `application/views/<entidad>/` con `index`, `crear` y
   `editar`, reutilizando `application/views/templates/header` y `footer`
   para mantener el mismo look con Bootstrap 5.
5. **Ruta**: accede por `index.php/<entidad>`, o agrégala en
   `application/config/routes.php` si quieres que sea la ruta por defecto.
6. Prueba las 4 operaciones en el navegador contra tu MySQL/MariaDB local
   antes de dar por terminado.

### Requisitos técnicos

- MySQL/MariaDB real (no arrays en memoria ni datos hardcodeados).
- Reutiliza los helpers de formulario de CI3 (`form_open`, `form_input`) y
  la librería `form_validation` — igual que en el ejemplo, nada de HTML de
  formulario sin validar en el servidor.
- Al menos una validación real de servidor (campo requerido, tipo numérico,
  longitud, etc.).
- Mantén `$config['csrf_protection']` activo — los formularios deben seguir
  incluyendo el token vía `form_open()`.

### Entregables

- La carpeta del CRUD funcionando (o el commit/rama correspondiente si ya
  vive en el repositorio del equipo).
- Captura de pantalla de las 4 operaciones (listar, crear, editar, eliminar)
  funcionando contra MySQL/MariaDB.

## Problemas encontrados

Durante la instalación en Windows surgieron varios problemas, todos resueltos:

1. **PHP no estaba instalado.** Windows no reconocía el comando `php`.
   Se resolvió instalando XAMPP (incluye PHP 8.2.12 + MySQL) y agregando
   `C:\xampp\php` a la variable de entorno `Path`.

2. **Composer no estaba instalado.** Se instaló con el instalador oficial
   de [getcomposer.org](https://getcomposer.org/download/), que detectó
   automáticamente el `php.exe` de XAMPP.

3. **`composer install` fallaba por incompatibilidad de PHP.** El
   `composer.lock` tenía fijada la versión `doctrine/instantiator 2.1.0`,
   que requiere PHP 8.4+, mientras que el proyecto corre con PHP 8.2.12.
   Esta dependencia solo se usa para testing (`phpunit`), no para la
   aplicación en sí, así que se resolvió instalando solo las dependencias
   de producción: `composer install --no-dev`.

4. **La carpeta `vendor/` incluida en el zip estaba corrupta/incompleta**
   (le faltaban archivos de `symfony/polyfill-php80`), probablemente por
   cómo se comprimió el proyecto originalmente. Se resolvió borrando la
   carpeta (`Remove-Item -Recurse -Force vendor`) y dejando que Composer
   la reconstruyera desde cero.

5. **Composer no podía descomprimir los paquetes descargados** (error:
   *"The zip extension and unzip/7z commands are both missing"*). La
   extensión `zip` de PHP venía desactivada por defecto en `php.ini`. Se
   resolvió editando `C:\xampp\php\php.ini` para descomentar la línea
   `extension=zip`.

6. **Timeout (HTTP 504) al descargar un paquete desde GitHub**
   (`symfony/polyfill-ctype`). Fue un problema momentáneo del lado de
   GitHub, no de la configuración local. Se resolvió limpiando la caché
   de Composer (`composer clear-cache`) y reintentando la instalación.

7. **Error de `sed` en Windows** al finalizar `composer install`
   (`"sed" no se reconoce como un comando...`). El proyecto trae un
   script post-instalación pensado para Linux/Mac que ajusta una
   dependencia de testing (`vfsstream`). Como esa dependencia no se
   instala con `--no-dev`, el error es inofensivo y no afecta a la
   aplicación.

8. **Error de conexión a la base de datos** (`Access denied for user
   ''@'localhost'`) al levantar la aplicación, a pesar de que el `.env`
   tenía las credenciales correctas. Se diagnosticó creando un script
   temporal que comparaba `getenv()` con `$_ENV`, confirmando que
   `getenv('DB_USERNAME')` devolvía `false` mientras que
   `$_ENV['DB_USERNAME']` sí tenía el valor `"root"` correctamente.

   La causa: la versión de PHP instalada vía XAMPP es un build **ZTS**
   (Zend Thread Safe), que en Windows tiene un comportamiento conocido
   donde `putenv()` (usado internamente por `vlucas/phpdotenv` para
   cargar el `.env`) no siempre sincroniza correctamente con `getenv()`.

   Se resolvió modificando `application/config/database.php` para usar
   `$_ENV` como respaldo cuando `getenv()` falla:

```php
   'hostname' => getenv('DB_HOSTNAME') ?: ($_ENV['DB_HOSTNAME'] ?? 'localhost'),
   'username' => getenv('DB_USERNAME') ?: ($_ENV['DB_USERNAME'] ?? ''),
   'password' => getenv('DB_PASSWORD') ?: ($_ENV['DB_PASSWORD'] ?? ''),
   'database' => getenv('DB_DATABASE') ?: ($_ENV['DB_DATABASE'] ?? ''),
```
9. **Los links internos (`base_url()`) apuntaban al puerto equivocado**
   (`localhost/productos/crear` en vez de `localhost:8000/...`),
   causando un error 404. La causa: `$config['base_url']` estaba vacío
   en `application/config/config.php`, por lo que CodeIgniter intentaba
   autodetectar la URL base, y esa autodetección no capturaba bien el
   puerto al tener Apache (puerto 80, usado para phpMyAdmin) corriendo
   en paralelo con el servidor de desarrollo de PHP (puerto 8000). Se
   resolvió configurando la URL base de forma explícita:

```php
   $config['base_url'] = 'http://localhost:8000/';
```

## Estructura del proyecto y flujo de una petición

CodeIgniter 3 organiza el código en `application/` siguiendo el patrón MVC:

- **Rutas**: `application/config/routes.php` — define el controlador por
  defecto (`Productos`). CI3 usa rutas por convención: una URL como
  `productos/editar/3` se traduce automáticamente a "controlador
  Productos, método editar, parámetro 3", sin necesidad de declarar cada
  ruta a mano.
- **Controladores**: `application/controllers/Productos.php` — reciben
  la petición, validan datos, llaman al modelo y cargan una vista.
- **Modelos**: `application/models/Producto_model.php` — contienen toda
  la lógica de acceso a la base de datos usando el Query Builder de
  CodeIgniter.
- **Vistas**: `application/views/productos/*.php` — solo se encargan de
  mostrar HTML, sin lógica de negocio ni consultas a la base.
- **Configuración**: `application/config/` (rutas, base de datos,
  autoload, etc.).
- **Dependencias**: gestionadas con Composer, declaradas en
  `composer.json`.

### Flujo de una petición (ejemplo: listar productos)

1. El usuario visita `/productos` (o `/`, ya que es el controlador por
   defecto).
2. El router de CodeIgniter dirige la petición al método `index()` del
   controlador `Productos`.
3. El controlador llama a `Producto_model::obtener_todos()`, que ejecuta
   una consulta `SELECT` ordenada por nombre usando el Query Builder.
4. El modelo devuelve los resultados al controlador.
5. El controlador carga la vista `productos/index.php`, pasándole los
   datos.
6. La vista recorre los productos con un `foreach` y genera el HTML de
   la tabla, que se envía de vuelta al navegador.

## Análisis del CRUD

| Operación | ¿Dónde se implementa? | ¿Cómo funciona? |
|---|---|---|
| **Crear** | `Productos::crear()` + `Producto_model::crear()` | Si la petición es POST, valida los datos con `form_validation` (campos requeridos, tipos numéricos). Si pasa, el modelo ejecuta `$this->db->insert('productos', $datos)`. Redirige con un mensaje de éxito vía `flashdata`. |
| **Consultar** | `Productos::index()` + `Producto_model::obtener_todos()` / `obtener($id)` | `obtener_todos()` corre `get('productos')->result()` ordenado por nombre. La vista escapa el texto con `html_escape()` para prevenir XSS. |
| **Actualizar** | `Productos::editar($id)` + `Producto_model::obtener($id)` / `actualizar($id, $datos)` | Busca el producto por `id` (404 si no existe). Si la validación falla, conserva en el formulario lo que el usuario escribió en vez de los datos viejos de la BD. Si pasa, ejecuta `where('id', $id)->update(...)`. |
| **Eliminar** | `Productos::eliminar($id)` + `Producto_model::eliminar($id)` | Ejecuta `where('id', $id)->delete('productos')`. La vista pide confirmación con `confirm()` en JavaScript antes de enviar el formulario, para evitar borrados accidentales. |

## Buenas prácticas investigadas (CodeIgniter)

Fuente: [Documentación oficial de seguridad de CodeIgniter 3](https://codeigniter.com/userguide3/general/security.html).

1. **Separación de responsabilidades (patrón MVC).** El controlador
   nunca escribe SQL, el modelo nunca genera HTML, la vista nunca
   consulta la base de datos. Cada capa tiene una sola responsabilidad,
   lo que facilita mantener y escalar el proyecto. Se ve reflejado en
   `Productos.php` (controlador), `Producto_model.php` (modelo) y
   `views/productos/*.php` (vistas).

2. **Validar, filtrar y escapar los datos de entrada.** La
   documentación oficial recomienda un proceso de tres pasos antes de
   aceptar cualquier dato externo: validar tipo/tamaño, filtrar
   asumiendo que está contaminado, y escapar antes de guardar o mostrar.
   El proyecto lo aplica con `form_validation` al crear/editar
   productos, y con `html_escape()` al mostrarlos en la vista.

3. **No confiar en ningún dato externo al código propio.** Esto no
   aplica solo a `$_POST`/`$_GET`, sino también a cookies, cabeceras
   HTTP y cualquier dato que no haya sido generado directamente por el
   propio código de la aplicación.

4. **El filtrado XSS se hace en la salida, nunca en la entrada.**
   Filtrar datos al momento de guardarlos puede modificarlos de forma
   indeseada (por ejemplo, corromper contraseñas). Por eso el escape
   (`html_escape()`) se hace al mostrar los datos, no al recibirlos.

5. **Protección CSRF integrada.** CodeIgniter activa protección CSRF
   automáticamente en toda petición que no sea GET, siempre que esté
   habilitada en `config/config.php` y los formularios estén
   correctamente armados con `form_open()`.

6. **Manejo correcto de contraseñas** (relevante si el proyecto del
   módulo maneja usuarios/login). Nunca texto plano ni Base64; siempre
   usar hashing fuerte como BCrypt, nunca algoritmos débiles como MD5 o
   SHA1.

7. **Configurar el entorno correctamente (`development` vs
   `production`).** En producción conviene desactivar `display_errors`
   para no exponer información sensible en los errores de PHP. Esto se
   controla con la constante `ENVIRONMENT` en `index.php`.

Son importantes porque el proyecto de CodeIgniter que exploramos ya
aplica varias de estas prácticas de forma real (separación MVC,
validación y escape de datos), lo cual sirve como referencia directa
para replicarlas en el proyecto del módulo.

### Verificación en el proyecto

Se revisó la configuración real del proyecto y se confirmó que ya
aplica dos de las prácticas anteriores:

- **`ENVIRONMENT`** (`index.php`, línea ~73): por defecto corre en
  `'development'`, pero está preparado para cambiar a `'production'`
  mediante la variable de entorno `CI_ENV` al desplegar.
- **`csrf_protection`** (`application/config/config.php`, línea ~460):
  está activada (`TRUE`). Los formularios del proyecto usan
  `form_open()` en vez de `<form>` manual, por lo que CodeIgniter
  inyecta el token CSRF automáticamente en cada uno.

  ## Reflexión técnica

**1. ¿Qué fue lo que más te costó entender del framework?**

Lo que más me costó entender fue un error de conexión a la base de datos
que aparecía a pesar de que mi archivo `.env` tenía las credenciales
correctas. Al investigar, descubrí que el problema no estaba en mi
configuración, sino en cómo mi versión de PHP en Windows (un build
llamado ZTS) maneja la función `getenv()`: aunque la librería que carga
el `.env` sí guardaba los valores correctamente en `$_ENV`, `getenv()`
no los detectaba. Lo comprobé creando un pequeño script de prueba que
comparaba ambos métodos. Esto me enseñó que no todos los errores están
en el código que uno escribe — a veces el problema está en cómo
interactúan el framework, el lenguaje y el sistema operativo entre sí, y
que aislar el problema con pruebas pequeñas es más efectivo que adivinar
la causa.

**2. ¿Qué parte de la estructura del proyecto te pareció más importante?**

La parte que me pareció más importante fue el controlador, porque es el
punto donde todo se conecta: recibe la petición del usuario, decide qué
validar, le pide los datos al modelo, y elige qué vista mostrar con esos
datos. Entender el controlador me ayudó a entender el resto de la
estructura, porque desde ahí se puede seguir el rastro hacia el modelo
(para ver cómo se accede a la base de datos) y hacia la vista (para ver
cómo se muestra la información). Es como el "director de orquesta" del
framework: no hace el trabajo pesado él mismo, pero coordina quién lo
hace.

**3. Explica con tus propias palabras cómo funciona una petición desde
que el usuario realiza una acción hasta que obtiene una respuesta.**

Cuando el usuario entra a la página principal, el navegador manda una
petición al servidor pidiendo la URL `/productos`. El router de
CodeIgniter recibe esa URL y, siguiendo la convención del framework, la
traduce automáticamente al controlador `Productos` y su método
`index()`, sin que haya que declarar esa ruta a mano. Dentro del
controlador, se llama al modelo `Producto_model`, específicamente al
método `obtener_todos()`, que se conecta a la base de datos y ejecuta
una consulta SQL (armada con el Query Builder) para traer todos los
productos ordenados por nombre. El modelo devuelve esos resultados al
controlador, y el controlador se los pasa a la vista
`productos/index.php`. La vista recorre esa lista con un `foreach` y
genera el HTML de la tabla con cada producto. Finalmente, ese HTML se
envía de vuelta al navegador, y el usuario ve la lista de productos en
pantalla.

**4. Menciona al menos 3 buenas prácticas que encontraste durante tu
investigación y explica por qué son importantes.**

Durante mi investigación encontré varias buenas prácticas, pero tres me
parecieron especialmente importantes:

- **La separación de responsabilidades (patrón MVC).** Es importante
  porque cada pieza del código tiene un solo trabajo: el controlador
  coordina, el modelo habla con la base de datos, y la vista solo
  muestra HTML. Esto lo comprobé en la práctica al probar el CRUD
  completo: nunca vi lógica de negocio mezclada con SQL, ni SQL
  mezclado con HTML. Si algo falla, sé exactamente en qué archivo
  buscar.
- **Validar, filtrar y escapar los datos de entrada.** Es importante
  porque protege la aplicación de datos maliciosos o mal formados,
  tanto al guardar información en la base de datos como al mostrarla
  de vuelta al usuario. Lo vi funcionando al crear y editar productos
  (la validación evita guardar datos incorrectos) y en la vista de
  listado, que usa `html_escape()` para evitar que el navegador
  interprete el contenido como código.
- **La protección CSRF activada por defecto.** Es importante porque
  previene que un atacante pueda enviar peticiones falsas a nombre de
  un usuario sin que este se dé cuenta. Lo interesante es que, como usé
  el proyecto sin modificarlo, esta protección estuvo funcionando en
  cada formulario que probé (crear, editar, eliminar) sin que yo
  tuviera que hacer nada extra para activarla.

**5. Menciona al menos un problema técnico que encontraste y explica
cómo lo solucionaste.**

El problema técnico más significativo que encontré fue un error de
conexión a la base de datos (`Access denied for user ''@'localhost'`) a
pesar de tener las credenciales correctas en el archivo `.env`. Lo
solucioné creando un script de diagnóstico temporal que comparaba los
valores de `getenv()` contra `$_ENV`, lo cual reveló que `getenv()`
devolvía `false` mientras `$_ENV` sí tenía el valor correcto. La causa
era un comportamiento conocido de los builds ZTS de PHP en Windows,
donde `putenv()` (usado por la librería que carga el `.env`) no siempre
sincroniza bien con `getenv()`. La solución fue modificar
`application/config/database.php` para que usara `$_ENV` como respaldo
cuando `getenv()` fallara.

**6. ¿Qué aprendiste durante esta actividad que consideras que te será
útil para el proyecto del módulo?**

Lo que más creo que me va a servir para el proyecto del módulo es,
primero, el flujo de trabajo con Git: aprender a hacer commits pequeños
y descriptivos que representen avances reales, en vez de subir todo de
una sola vez al final. Segundo, saber instalar y configurar un entorno
de desarrollo PHP desde cero (PHP, Composer, MySQL, variables de
entorno), porque ahora entiendo qué hace cada pieza y no solo sigo pasos
sin saber por qué. Y tercero, las buenas prácticas de CodeIgniter que
investigué y vi aplicadas en código real —como la separación MVC, la
validación de datos y el escape de salida— porque me dan un punto de
partida claro de cómo estructurar y proteger mi propio proyecto en vez
de empezar a programar sin ningún criterio.

## Ejercicio de práctica — CRUD de Clientes

Siguiendo la sección "🧪 Ejercicio de práctica" de este README (parte de
la tarea de familiarización con el stack, proyecto "Oficina del Agua"),
se construyó un segundo CRUD completo para la entidad **Clientes**,
replicando exactamente el mismo patrón que usa `productos`:

- **Tabla**: `clientes` (`database/schema_clientes.sql`) — campos
  `nombre`, `direccion`, `telefono`, `numero_cuenta`.
- **Modelo**: `application/models/Cliente_model.php` — mismos métodos
  que `Producto_model.php` (`obtener_todos`, `obtener`, `crear`,
  `actualizar`, `eliminar`) usando Query Builder.
- **Controlador**: `application/controllers/Clientes.php` — mismas 4
  acciones que `Productos.php` (`index`, `crear`, `editar`, `eliminar`),
  con validación de servidor vía `form_validation` en los 4 campos.
- **Vistas**: `application/views/clientes/` (`index`, `crear`, `editar`)
  — reutilizan `templates/header` y `templates/footer`, igual estilo
  Bootstrap 5.
- Se accede en `http://localhost:8000/index.php/clientes`.

Las 4 operaciones (crear, listar, editar, eliminar) se probaron en el
navegador contra la base de datos local, con protección CSRF activa en
los formularios (heredada de la configuración global del proyecto).

Un problema encontrado al armarlo: al crear el archivo del modelo
(`Cliente_model.php`), CodeIgniter lanzaba el error *"No se pudo
encontrar el modelo que especificó: Cliente_model"*. La causa fue que el
archivo no se había guardado correctamente en `application/models/`
(quedó sin crear la primera vez). Se resolvió creando el archivo de
nuevo directamente en esa carpeta desde el explorador de VS Code.